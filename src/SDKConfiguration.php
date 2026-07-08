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
final readonly class SDKConfiguration
{
    public const string SDK_VERSION = '0.1.0';

    public string $userAgent;

    public function __construct(
        public Transport $transport,
        public TokenProvider $tokenProvider,
        public string $serverUrl,
        public LoggerInterface $logger = new NullLogger(),
    ) {
        $this->userAgent = 'kount-commerce-php-sdk/' . self::SDK_VERSION;
    }
}
