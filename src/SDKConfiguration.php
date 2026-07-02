<?php

declare(strict_types=1);

namespace Kount;

use Kount\Auth\TokenProvider;
use Kount\Http\Transport;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * Immutable runtime configuration assembled by KountCommerceApiBuilder.
 */
final class SDKConfiguration
{
    public const SDK_VERSION = '0.1.0';

    public readonly string $userAgent;

    public function __construct(
        public readonly Transport $transport,
        public readonly TokenProvider $tokenProvider,
        public readonly string $serverUrl,
        public readonly LoggerInterface $logger = new NullLogger(),
    ) {
        $this->userAgent = 'kount-commerce-php-sdk/' . self::SDK_VERSION;
    }
}
