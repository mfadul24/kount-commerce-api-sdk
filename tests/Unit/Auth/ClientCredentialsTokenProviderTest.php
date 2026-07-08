<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Auth;

use Kount\Auth\ClientCredentialsTokenProvider;
use Kount\Exception\AuthenticationException;
use Kount\Exception\KountException;
use Kount\Exception\TransportException;
use Kount\Http\Transport;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use Kount\Tests\Support\MockNetworkException;
use Kount\Tests\Support\SpyCachePool;
use Nyholm\Psr7\Request;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class ClientCredentialsTokenProviderTest extends TestCase
{
    use BuildsResponses;

    private const string TOKEN_URL = 'https://login.example.test/oauth2/app/v1/token';

    private MockHttpClient $http;

    protected function setUp(): void
    {
        $this->http = new MockHttpClient();
    }

    private function provider(?SpyCachePool $cache = null): ClientCredentialsTokenProvider
    {
        return ClientCredentialsTokenProvider::fromClientCredentials(
            clientId: 'client-id',
            clientSecret: 'client-secret',
            tokenUrl: self::TOKEN_URL,
            cache: $cache,
            transport: new Transport(client: $this->http),
        );
    }

    public function testExchangesClientCredentialsForBearerToken(): void
    {
        $this->http->queue($this->tokenResponse('bearer-abc'));

        self::assertSame('bearer-abc', $this->provider()->getToken());

        $request = $this->http->requests[0];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(self::TOKEN_URL, (string) $request->getUri());
        self::assertSame('Basic ' . base64_encode('client-id:client-secret'), $request->getHeaderLine('Authorization'));
        self::assertSame('application/x-www-form-urlencoded', $request->getHeaderLine('Content-Type'));
        self::assertSame('grant_type=client_credentials&scope=k1_integration_api', (string) $request->getBody());
    }

    public function testSendsPreEncodedApiKeyVerbatimAsBasicCredential(): void
    {
        $this->http->queue($this->tokenResponse('bearer-abc'));

        $apiKey = base64_encode('client-id:client-secret');
        $provider = ClientCredentialsTokenProvider::fromApiKey(
            apiKey: $apiKey,
            tokenUrl: self::TOKEN_URL,
            transport: new Transport(client: $this->http),
        );

        self::assertSame('bearer-abc', $provider->getToken());
        self::assertSame('Basic ' . $apiKey, $this->http->requests[0]->getHeaderLine('Authorization'));
    }

    public function testEmptyApiKeyIsRejectedUpFront(): void
    {
        try {
            ClientCredentialsTokenProvider::fromApiKey(apiKey: ' ', tokenUrl: self::TOKEN_URL);
            self::fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            self::assertInstanceOf(KountException::class, $e);
        }
    }

    public function testMemoizesTokenWithoutCachePool(): void
    {
        $this->http->queue($this->tokenResponse());

        $provider = $this->provider();
        $provider->getToken();
        $provider->getToken();

        self::assertSame(1, $this->http->sentCount(), 'second getToken() must not hit the network');
    }

    public function testStoresTokenInPsr6CacheWithSkewedTtl(): void
    {
        $cache = new SpyCachePool();
        $this->http->queue($this->tokenResponse('bearer-abc', expiresIn: 1200));

        $this->provider($cache)->getToken();

        self::assertCount(1, $cache->recordedTtls);
        self::assertSame(1200 - 60, array_values($cache->recordedTtls)[0], 'TTL must be expires_in minus the 60s skew');
    }

    public function testServesTokenFromSharedCacheWithoutNetwork(): void
    {
        $cache = new SpyCachePool();
        $this->http->queue($this->tokenResponse('bearer-abc'));
        $this->provider($cache)->getToken();

        // Fresh provider instance (new process), same pool: no new HTTP call.
        self::assertSame('bearer-abc', $this->provider($cache)->getToken());
        self::assertSame(1, $this->http->sentCount());
    }

    public function testForceRefreshInvalidatesCacheAndFetchesFreshToken(): void
    {
        $cache = new SpyCachePool();
        $this->http->queue($this->tokenResponse('bearer-old'), $this->tokenResponse('bearer-new'));

        $provider = $this->provider($cache);
        self::assertSame('bearer-old', $provider->getToken());
        self::assertSame('bearer-new', $provider->forceRefresh());
        self::assertSame('bearer-new', $provider->getToken(), 'refreshed token must be served afterwards');
        self::assertSame(2, $this->http->sentCount());
    }

    public function testRejectedCredentialsThrowAuthenticationException(): void
    {
        $this->http->queue($this->jsonResponse(401, '{"error":"invalid_client"}'));

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('401');
        $this->provider()->getToken();
    }

    public function testMissingAccessTokenThrowsAuthenticationException(): void
    {
        $this->http->queue($this->jsonResponse(200, '{"token_type":"Bearer"}'));

        $this->expectException(AuthenticationException::class);
        $this->provider()->getToken();
    }

    public function testInvalidJsonThrowsAuthenticationException(): void
    {
        $this->http->queue($this->jsonResponse(200, 'not json'));

        $this->expectException(AuthenticationException::class);
        $this->provider()->getToken();
    }

    public function testServiceUnavailableIncludesStatusInMessage(): void
    {
        $this->http->queue($this->jsonResponse(503, 'try again later'));

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('503');
        $this->provider()->getToken();
    }

    public function testHugeErrorBodyIsTruncatedInTheMessage(): void
    {
        $this->http->queue(new Response(502, [], str_repeat('x', 3000)));

        try {
            $this->provider()->getToken();
            self::fail('expected AuthenticationException');
        } catch (AuthenticationException $e) {
            self::assertLessThan(700, strlen($e->getMessage()));
            self::assertStringContainsString('[truncated]', $e->getMessage());
        }
    }

    public function testNetworkFailureSurfacesAsTransportException(): void
    {
        $this->http->queue(new MockNetworkException(new Request('POST', self::TOKEN_URL)));

        $this->expectException(TransportException::class);
        $this->provider()->getToken();
    }

    public function testZeroExpiresInDisablesCachingAndRefetches(): void
    {
        $cache = new SpyCachePool();
        $this->http->queue(
            $this->tokenResponse('t1', expiresIn: 0),
            $this->tokenResponse('t2', expiresIn: 0),
        );

        $provider = $this->provider($cache);
        self::assertSame('t1', $provider->getToken());
        self::assertSame('t2', $provider->getToken(), 'an immediately-stale token must be refetched');
        self::assertSame([], $cache->recordedTtls, 'a zero TTL must not be written to the pool');
        self::assertSame(2, $this->http->sentCount());
    }

    public function testEmptyCredentialsAreRejectedUpFront(): void
    {
        try {
            ClientCredentialsTokenProvider::fromClientCredentials(clientId: ' ', clientSecret: 'x', tokenUrl: self::TOKEN_URL);
            self::fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            self::assertInstanceOf(KountException::class, $e);
        }
    }
}
