<?php

declare(strict_types=1);

namespace Kount;

use Kount\Auth\ClientCredentialsTokenProvider;
use Kount\Auth\StaticTokenProvider;
use Kount\Auth\TokenProvider;
use Kount\Exception\InvalidArgumentException;
use Kount\Http\Transport;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * Fluent builder for the SDK. Everything is optional except credentials:
 * configure them with setOAuth(), setTokenProvider() or setSecurity().
 *
 * An explicit setTokenProvider()/setSecurity() always wins over setOAuth(),
 * regardless of call order. A token URL set explicitly (via setOAuth() or
 * useSandbox()) is never overwritten by a later call that omits one.
 */
class KountCommerceApiBuilder
{
    private ?ClientInterface $client = null;

    private ?RequestFactoryInterface $requestFactory = null;

    private ?StreamFactoryInterface $streamFactory = null;

    private ?TokenProvider $tokenProvider = null;

    private ?CacheItemPoolInterface $tokenCache = null;

    private ?string $clientId = null;

    private ?string $clientSecret = null;

    private ?string $apiKey = null;

    private ?string $tokenUrl = null;

    private string $serverUrl = KountCommerceApi::SERVER_PRODUCTION;

    private LoggerInterface $logger;

    public function __construct()
    {
        $this->logger = new NullLogger();
    }

    /**
     * Inject any PSR-18 client (with your retry/timeout policy configured on
     * it). Omit to let php-http/discovery find an installed one.
     */
    public function setClient(ClientInterface $client): self
    {
        $this->client = $client;

        return $this;
    }

    public function setRequestFactory(RequestFactoryInterface $requestFactory): self
    {
        $this->requestFactory = $requestFactory;

        return $this;
    }

    public function setStreamFactory(StreamFactoryInterface $streamFactory): self
    {
        $this->streamFactory = $streamFactory;

        return $this;
    }

    /**
     * OAuth2 client-credentials. Pass a PSR-6 pool to reuse the ~20-minute
     * bearer token across processes (TTL = expires_in - 60s skew).
     * A null $tokenUrl keeps any token URL set earlier (e.g. by useSandbox()).
     */
    public function setOAuth(
        string $clientId,
        #[\SensitiveParameter]
        string $clientSecret,
        ?CacheItemPoolInterface $tokenCache = null,
        ?string $tokenUrl = null,
    ): self {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->tokenCache = $tokenCache;
        if ($tokenUrl !== null) {
            $this->tokenUrl = $tokenUrl;
        }

        return $this;
    }

    /**
     * OAuth2 client-credentials via Kount's pre-encoded Basic API key — the
     * single ready-made base64 of "clientId:clientSecret" that tenants such as
     * DS24 are issued instead of a discrete id/secret pair. Otherwise behaves
     * exactly like setOAuth(): pass a PSR-6 pool to reuse the bearer token, and
     * a null $tokenUrl keeps any token URL set earlier (e.g. by useSandbox()).
     */
    public function setApiKey(
        #[\SensitiveParameter]
        string $apiKey,
        ?CacheItemPoolInterface $tokenCache = null,
        ?string $tokenUrl = null,
    ): self {
        $this->apiKey = $apiKey;
        $this->tokenCache = $tokenCache;
        if ($tokenUrl !== null) {
            $this->tokenUrl = $tokenUrl;
        }

        return $this;
    }

    public function setTokenProvider(TokenProvider $tokenProvider): self
    {
        $this->tokenProvider = $tokenProvider;

        return $this;
    }

    /**
     * Use a pre-fetched static bearer token. Prefer setOAuth(); a static
     * token cannot be refreshed on 401.
     */
    public function setSecurity(#[\SensitiveParameter] string $bearerToken): self
    {
        $this->tokenProvider = new StaticTokenProvider($bearerToken);

        return $this;
    }

    public function setServerUrl(string $serverUrl): self
    {
        $this->serverUrl = $serverUrl;

        return $this;
    }

    /**
     * Point the SDK at the Kount sandbox (API host + sandbox token
     * endpoint). If your sandbox onboarding material names a different OAuth
     * token endpoint, pass it here; a token URL already set explicitly is
     * kept.
     */
    public function useSandbox(?string $tokenUrl = null): self
    {
        $this->serverUrl = KountCommerceApi::SERVER_SANDBOX;
        $this->tokenUrl = $tokenUrl ?? $this->tokenUrl ?? KountCommerceApi::TOKEN_URL_SANDBOX;

        return $this;
    }

    public function setLogger(LoggerInterface $logger): self
    {
        $this->logger = $logger;

        return $this;
    }

    public function build(): KountCommerceApi
    {
        $transport = new Transport($this->client, $this->requestFactory, $this->streamFactory);

        $tokenProvider = $this->tokenProvider;
        if (!$tokenProvider instanceof TokenProvider && $this->apiKey !== null) {
            $tokenProvider = ClientCredentialsTokenProvider::fromApiKey(
                apiKey: $this->apiKey,
                tokenUrl: $this->tokenUrl ?? KountCommerceApi::TOKEN_URL_PRODUCTION,
                cache: $this->tokenCache,
                transport: $transport,
            );
        }
        if (!$tokenProvider instanceof TokenProvider && $this->clientId !== null && $this->clientSecret !== null) {
            $tokenProvider = ClientCredentialsTokenProvider::fromClientCredentials(
                clientId: $this->clientId,
                clientSecret: $this->clientSecret,
                tokenUrl: $this->tokenUrl ?? KountCommerceApi::TOKEN_URL_PRODUCTION,
                cache: $this->tokenCache,
                transport: $transport,
            );
        }

        if (!$tokenProvider instanceof TokenProvider) {
            throw new InvalidArgumentException(
                'No credentials configured: call setOAuth(), setApiKey(), setTokenProvider() or setSecurity() before build().',
            );
        }

        return new KountCommerceApi(new SDKConfiguration(
            transport: $transport,
            tokenProvider: $tokenProvider,
            serverUrl: $this->serverUrl,
            logger: $this->logger,
        ));
    }
}
