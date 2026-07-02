<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Legacy;

use Kount\Exception\ApiException;
use Kount\KountCommerceApi;
use Kount\Legacy\Inquiry;
use Kount\Legacy\RisClient;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use PHPUnit\Framework\TestCase;

final class RisClientTest extends TestCase
{
    use BuildsResponses;

    private MockHttpClient $http;

    private RisClient $ris;

    protected function setUp(): void
    {
        $this->http = new MockHttpClient();
        $this->ris = new RisClient(
            KountCommerceApi::builder()
                ->setClient($this->http)
                ->setOAuth('client-id', 'client-secret')
                ->build(),
        );
    }

    public function testProcessTranslatesInquiryAndExposesLegacyAccessors(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('evaluate-success.json')),
        );

        $response = $this->ris->process(
            (new Inquiry())
                ->setSessionId('d121cd7a6ab34a6f9fe2c85026a70bb0')
                ->setOrderNumber('M-1001')
                ->setTotal(1999)
                ->setCurrency('EUR'),
        );

        $apiRequest = $this->http->requests[1];
        self::assertStringContainsString('riskInquiry=true', (string) $apiRequest->getUri());
        self::assertStringContainsString('"merchantOrderId":"M-1001"', (string) $apiRequest->getBody());
        self::assertStringContainsString('"orderTotal":"1999"', (string) $apiRequest->getBody());

        self::assertSame('A', $response->getDecision());
        self::assertSame('APPROVE', $response->getDecisionRaw());
        self::assertSame(62.4, $response->getOmniscore());
        self::assertSame(62.4, $response->getScore(), 'getScore() must alias getOmniscore()');
        self::assertNull($response->getReason());
        self::assertSame('M-1001', $response->getRaw()->order?->merchantOrderId);
    }

    public function testKountExceptionsPassThroughProcessUnchanged(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(500, $this->fixture('error-400.json')),
        );

        $this->expectException(ApiException::class);
        $this->ris->process(
            (new Inquiry())->setSessionId('sess-1')->setOrderNumber('M-1001'),
        );
    }
}
