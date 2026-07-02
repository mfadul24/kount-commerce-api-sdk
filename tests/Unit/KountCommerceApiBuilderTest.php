<?php

declare(strict_types=1);

namespace Kount\Tests\Unit;

use Kount\Exception\KountException;
use Kount\KountCommerceApi;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use PHPUnit\Framework\TestCase;

final class KountCommerceApiBuilderTest extends TestCase
{
    use BuildsResponses;

    private MockHttpClient $http;

    protected function setUp(): void
    {
        $this->http = new MockHttpClient();
    }

    private function tokenRequestUri(KountCommerceApi $sdk): string
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('get-success.json')),
        );
        $sdk->orders->get('abc');

        return (string) $this->http->requests[0]->getUri();
    }

    public function testSetOAuthAfterUseSandboxKeepsTheSandboxTokenUrl(): void
    {
        $sdk = KountCommerceApi::builder()
            ->setClient($this->http)
            ->useSandbox('https://login-sandbox.example/oauth2/app/v1/token')
            ->setOAuth('id', 'secret')
            ->build();

        self::assertSame('https://login-sandbox.example/oauth2/app/v1/token', $this->tokenRequestUri($sdk));
    }

    public function testExplicitTokenUrlSurvivesLaterUseSandbox(): void
    {
        $sdk = KountCommerceApi::builder()
            ->setClient($this->http)
            ->setOAuth('id', 'secret', tokenUrl: 'https://login.example/custom/token')
            ->useSandbox()
            ->build();

        self::assertSame('https://login.example/custom/token', $this->tokenRequestUri($sdk));
    }

    public function testUseSandboxDefaultsToTheSandboxTokenEndpoint(): void
    {
        $sdk = KountCommerceApi::builder()
            ->setClient($this->http)
            ->useSandbox()
            ->setOAuth('id', 'secret')
            ->build();

        self::assertSame(KountCommerceApi::TOKEN_URL_SANDBOX, $this->tokenRequestUri($sdk));
        self::assertStringStartsWith(
            KountCommerceApi::SERVER_SANDBOX,
            (string) $this->http->requests[1]->getUri(),
            'API calls must target the sandbox host',
        );
    }

    public function testMissingCredentialsAreRejectedAsKountException(): void
    {
        try {
            KountCommerceApi::builder()->build();
            self::fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            self::assertInstanceOf(KountException::class, $e);
        }
    }
}
