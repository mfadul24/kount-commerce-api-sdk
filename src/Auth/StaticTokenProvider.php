<?php

declare(strict_types=1);

namespace Kount\Auth;

use Kount\Exception\AuthenticationException;
use Kount\Exception\InvalidArgumentException;

/**
 * Wraps a caller-supplied bearer token. A forced refresh cannot mint a new
 * token, so a 401 with a static token surfaces as AuthenticationException.
 */
final class StaticTokenProvider implements TokenProvider
{
    public function __construct(
        #[\SensitiveParameter]
        private readonly string $token,
    ) {
        if (trim($token) === '') {
            throw new InvalidArgumentException('Bearer token must not be empty.');
        }
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function forceRefresh(): string
    {
        throw new AuthenticationException(
            'The API rejected the configured static bearer token (401) and a static token cannot be refreshed. '
            . 'Supply fresh credentials or use ClientCredentialsTokenProvider.',
        );
    }
}
