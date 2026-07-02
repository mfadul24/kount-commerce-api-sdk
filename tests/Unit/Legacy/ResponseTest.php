<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Legacy;

use Kount\Legacy\Response;
use Kount\Models\Components\CommerceorchestratorV2Order;
use Kount\Models\Components\EvaluateOrderRiskResponse;
use Kount\Models\Components\PaymentsDecisionPaymentsDecision;
use Kount\Models\Components\RiskInquiry;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ResponseTest extends TestCase
{
    private static function response(?RiskInquiry $riskInquiry): Response
    {
        return new Response(new EvaluateOrderRiskResponse(
            version: '0.0.1',
            order: new CommerceorchestratorV2Order(orderId: 'o-1', riskInquiry: $riskInquiry),
        ));
    }

    /**
     * @return iterable<string, array{PaymentsDecisionPaymentsDecision, string}>
     */
    public static function decisions(): iterable
    {
        yield 'approve' => [PaymentsDecisionPaymentsDecision::Approve, 'A'];
        yield 'decline' => [PaymentsDecisionPaymentsDecision::Decline, 'D'];
        yield 'review' => [PaymentsDecisionPaymentsDecision::Review, 'R'];
    }

    #[DataProvider('decisions')]
    public function testMapsDecisionsToLegacySingleLetters(PaymentsDecisionPaymentsDecision $decision, string $expected): void
    {
        self::assertSame($expected, self::response(new RiskInquiry(decision: $decision))->getDecision());
    }

    public function testMissingDecisionYieldsNull(): void
    {
        $response = self::response(new RiskInquiry(omniscore: 12.3));

        self::assertNull($response->getDecision());
        self::assertNull($response->getDecisionRaw());
    }

    public function testExposesRawDecisionScoreAndReason(): void
    {
        $response = self::response(new RiskInquiry(
            decision: PaymentsDecisionPaymentsDecision::Review,
            omniscore: 88.5,
            reasonCode: 'MERCHANT-RC-7',
        ));

        self::assertSame('REVIEW', $response->getDecisionRaw());
        self::assertSame(88.5, $response->getOmniscore());
        self::assertSame(88.5, $response->getScore());
        self::assertSame('MERCHANT-RC-7', $response->getReason());
        self::assertSame('o-1', $response->getRaw()->order?->orderId);
    }
}
