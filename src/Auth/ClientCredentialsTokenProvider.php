<?php

declare(strict_types=1);

namespace Kount\Auth;

use Kount\Exception\AuthenticationException;
use Kount\Exception\InvalidArgumentException;
use Kount\Http\Transport;
use Psr\Cache\CacheItemPoolInterface;

/**
 * OAuth2 client-credentials flow against the Kount 360 (Okta) token
 * endpoint. An optional PSR-6 pool lets the ~20-minute bearer token be
 * reused across processes; without one the token is memoized for the
 * lifetime of this instance only.
 *
 * Kount issues the client-credentials secret in two shapes. Some tenants
 * receive a clientId/clientSecret pair (use {@see fromClientCredentials()});
 * others — including DS24 — receive a single pre-encoded Basic API key, the
 * ready-made base64 of "clientId:clientSecret" (use {@see fromApiKey()}).
 * Both funnel into the same Basic authorization header, so the class stores
 * only that encoded credential and never needs to split it apart.
 */
final class ClientCredentialsTokenProvider implements TokenProvider
{
    public const string DEFAULT_SCOPE = 'k1_integration_api';

    /**
     * Seconds subtracted from expires_in so a token is never used right at
     * its expiry boundary (clock skew, in-flight time).
     */
    private const int EXPIRY_SKEW_SECONDS = 60;

    private ?string $memoizedToken = null;

    private int $memoizedTokenExpiresAt = 0;

    /**
     * @param string $basicCredential the base64 payload of the Basic header,
     *                                 i.e. base64_encode("clientId:clientSecret")
     */
    private function __construct(
        #[\SensitiveParameter]
        private readonly string $basicCredential,
        private readonly string $tokenUrl,
        private readonly string $scope,
        private readonly ?CacheItemPoolInterface $cache,
        private ?Transport $transport,
    ) {
    }

    /**
     * Build from Kount's pre-encoded Basic API key: the ready-made base64 of
     * "clientId:clientSecret" that tenants such as DS24 are handed as a single
     * value. It is used verbatim as the Basic header payload — no decoding.
     */
    public static function fromApiKey(
        #[\SensitiveParameter]
        string $apiKey,
        string $tokenUrl,
        string $scope = self::DEFAULT_SCOPE,
        ?CacheItemPoolInterface $cache = null,
        ?Transport $transport = null,
    ): self {
        if (trim($apiKey) === '') {
            throw new InvalidArgumentException('OAuth2 API key must not be empty.');
        }

        return new self(trim($apiKey), $tokenUrl, $scope, $cache, $transport);
    }

    /**
     * Build from a discrete clientId/clientSecret pair; they are base64-encoded
     * into the Basic header for you.
     */
    public static function fromClientCredentials(
        string $clientId,
        #[\SensitiveParameter]
        string $clientSecret,
        string $tokenUrl,
        string $scope = self::DEFAULT_SCOPE,
        ?CacheItemPoolInterface $cache = null,
        ?Transport $transport = null,
    ): self {
        if (trim($clientId) === '' || trim($clientSecret) === '') {
            throw new InvalidArgumentException('OAuth2 clientId and clientSecret must not be empty.');
        }

        return new self(base64_encode($clientId . ':' . $clientSecret), $tokenUrl, $scope, $cache, $transport);
    }

    public function getToken(): string
    {
        if ($this->memoizedToken !== null && time() < $this->memoizedTokenExpiresAt) {
            return $this->memoizedToken;
        }

        if ($this->cache instanceof CacheItemPoolInterface) {
            $item = $this->cache->getItem($this->cacheKey());
            if ($item->isHit()) {
                $token = $item->get();
                if (is_string($token) && $token !== '') {
                    $this->memoizedToken = $token;
                    // The pool enforces the real TTL; the memo just avoids pool round-trips.
                    $this->memoizedTokenExpiresAt = time() + self::EXPIRY_SKEW_SECONDS;

                    return $token;
                }
            }
        }

        return $this->fetchAndStore();
    }

    public function forceRefresh(): string
    {
        $this->memoizedToken = null;
        $this->memoizedTokenExpiresAt = 0;
        $this->cache?->deleteItem($this->cacheKey());

        return $this->fetchAndStore();
    }

    private function fetchAndStore(): string
    {
        $transport = $this->transport ??= new Transport();
        $request = $transport->createRequest(
            'POST',
            $this->tokenUrl,
            headers: [
                'Accept' => 'application/json',
                'Authorization' => 'Basic ' . $this->basicCredential,
            ],
            formBody: http_build_query([
                'grant_type' => 'client_credentials',
                'scope' => $this->scope,
            ]),
        );

        $response = $transport->send($request);
        $body = (string) $response->getBody();

        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            // Bodies land in logs via the message; cap non-Kount payloads
            // (HTML gateway pages, ...) at a snippet.
            throw new AuthenticationException(sprintf(
                'OAuth2 token endpoint %s answered %d: %s',
                $this->tokenUrl,
                $response->getStatusCode(),
                strlen($body) > 512 ? substr($body, 0, 512) . '... [truncated]' : $body,
            ));
        }

        try {
            $decoded = json_decode($body, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new AuthenticationException('OAuth2 token endpoint returned invalid JSON.', 0, $e);
        }

        $token = is_array($decoded) ? ($decoded['access_token'] ?? null) : null;
        $expiresIn = is_array($decoded) ? ($decoded['expires_in'] ?? null) : null;

        if (!is_string($token) || $token === '') {
            throw new AuthenticationException('OAuth2 token response contains no usable access_token.');
        }

        $expiresInSeconds = 0;
        if (is_int($expiresIn)) {
            $expiresInSeconds = $expiresIn;
        } elseif (is_string($expiresIn) && ctype_digit($expiresIn)) {
            $expiresInSeconds = (int) $expiresIn;
        }
        $ttl = max(0, $expiresInSeconds - self::EXPIRY_SKEW_SECONDS);

        $this->memoizedToken = $token;
        $this->memoizedTokenExpiresAt = time() + $ttl;

        if ($this->cache instanceof CacheItemPoolInterface && $ttl > 0) {
            $item = $this->cache->getItem($this->cacheKey());
            $item->set($token);
            $item->expiresAfter($ttl);
            $this->cache->save($item);
        }

        return $token;
    }

    private function cacheKey(): string
    {
        // Keyed by the encoded credential so distinct tenants never share a
        // cached token; hashed to keep the key PSR-6-safe.
        return 'kount_token_' . hash('sha256', $this->basicCredential . '|' . $this->scope . '|' . $this->tokenUrl);
    }
}
