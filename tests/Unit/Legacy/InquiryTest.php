<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Legacy;

use Kount\Exception\KountException;
use Kount\Exception\UnsupportedFeatureException;
use Kount\Legacy\Inquiry;
use PHPUnit\Framework\TestCase;

final class InquiryTest extends TestCase
{
    public function testMapsLegacyFieldsOntoOrderPostBody(): void
    {
        $body = (new Inquiry())
            ->setSessionId('d121cd7a6ab34a6f9fe2c85026a70bb0')
            ->setOrderNumber('ORDER-4711')
            ->setEmail('customer@example.com')
            ->setTotal(1999)
            ->setCurrency('EUR')
            ->setIpAddress('203.0.113.10')
            ->toOrderPostBody();

        self::assertSame('ORDER-4711', $body->merchantOrderId);
        self::assertSame('d121cd7a6ab34a6f9fe2c85026a70bb0', $body->deviceSessionId);
        self::assertSame('203.0.113.10', $body->userIp);

        self::assertNotNull($body->transactions);
        self::assertCount(1, $body->transactions);
        $transaction = $body->transactions[0];
        self::assertSame('1999', $transaction->orderTotal);
        self::assertSame('EUR', $transaction->currency);
        self::assertSame('customer@example.com', $transaction->billedPerson?->emailAddress);
    }

    public function testOmitsTransactionWhenNoMonetaryOrContactDataWasSet(): void
    {
        $body = (new Inquiry())
            ->setSessionId('sess-1')
            ->setOrderNumber('ORDER-1')
            ->toOrderPostBody();

        self::assertNull($body->transactions);
    }

    public function testMissingOrderNumberIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Inquiry())->setSessionId('sess-1')->toOrderPostBody();
    }

    public function testMissingSessionIdIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Inquiry())->setOrderNumber('ORDER-1')->toOrderPostBody();
    }

    public function testNegativeTotalIsRejected(): void
    {
        try {
            (new Inquiry())->setTotal(-100);
            self::fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            self::assertInstanceOf(KountException::class, $e);
        }
    }

    public function testKhashEncodingThrowsUnsupportedFeatureException(): void
    {
        $this->expectException(UnsupportedFeatureException::class);
        (new Inquiry())->setKhashPaymentEncoding();
    }

    public function testMaskedPaymentThrowsUnsupportedFeatureException(): void
    {
        $this->expectException(UnsupportedFeatureException::class);
        (new Inquiry())->setPaymentMasked('411111XXXXXX1111');
    }
}
