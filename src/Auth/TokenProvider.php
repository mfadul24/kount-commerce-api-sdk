<?php

declare(strict_types=1);

namespace Kount\Auth;

use Kount\Exception\AuthenticationException;
use Kount\Exception\TransportException;

interface TokenProvider
{
    /**
     * Return a currently valid bearer token, using any configured cache.
     *
     * @throws AuthenticationException when the token endpoint rejects the credentials or answers unusably
     * @throws TransportException when the token endpoint cannot be reached at all
     */
    public function getToken(): string;

    /**
     * Discard any cached token and obtain a fresh one. Used by the single
     * implicit 401 retry.
     *
     * @throws AuthenticationException when the token endpoint rejects the credentials or answers unusably
     * @throws TransportException when the token endpoint cannot be reached at all
     */
    public function forceRefresh(): string;
}
