<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Auth;

use Kount\Auth\StaticTokenProvider;
use Kount\Exception\AuthenticationException;
use Kount\Exception\KountException;
use PHPUnit\Framework\TestCase;

final class StaticTokenProviderTest extends TestCase
{
    public function testReturnsConfiguredToken(): void
    {
        self::assertSame('abc', (new StaticTokenProvider('abc'))->getToken());
    }

    public function testForceRefreshThrowsBecauseStaticTokensCannotBeMinted(): void
    {
        $this->expectException(AuthenticationException::class);
        (new StaticTokenProvider('abc'))->forceRefresh();
    }

    public function testEmptyTokenIsRejected(): void
    {
        try {
            new StaticTokenProvider('  ');
            self::fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            self::assertInstanceOf(KountException::class, $e);
        }
    }

    public function testTokenParameterIsMarkedSensitive(): void
    {
        $parameter = (new \ReflectionClass(StaticTokenProvider::class))->getConstructor()?->getParameters()[0];

        self::assertNotNull($parameter);
        self::assertNotEmpty(
            $parameter->getAttributes(\SensitiveParameter::class),
            'the bearer token must not appear in stack-trace arguments',
        );
    }
}
