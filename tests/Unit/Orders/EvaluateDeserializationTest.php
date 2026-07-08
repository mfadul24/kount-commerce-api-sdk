<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Orders;

use Kount\KountCommerceApi;
use Kount\Models\Components\OrderPostBody;
use Kount\Models\Components\PaymentsDecisionPaymentsDecision;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Replays the raw Kount sandbox response for POST /commerce/v2/orders?riskInquiry=true,
 * which carries a valid risk decision alongside an empty-string top-level
 * creationDateTime. The whole call must return the decision, not throw.
 */
final class EvaluateDeserializationTest extends TestCase
{
    use BuildsResponses;

    public function testEvaluateReturnsDecisionWhenOrderDateIsEmptyString(): void
    {
        $http = new MockHttpClient();
        $sdk = KountCommerceApi::builder()
            ->setClient($http)
            ->setOAuth('client-id', 'client-secret')
            ->build();

        $http->queue(
            $this->tokenResponse('token-1'),
            $this->jsonResponse(200, (string) json_encode([
                'version' => '0.0.1',
                'order' => [
                    'orderId' => '0f8ki2qmxky1lu2h',
                    'creationDateTime' => '',
                    'riskInquiry' => [
                        'decision' => 'APPROVE',
                        'omniscore' => 65.4,
                    ],
                ],
            ])),
        );

        $result = $sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'));

        $order = $result->order;
        self::assertNotNull($order);
        self::assertSame('0f8ki2qmxky1lu2h', $order->orderId);
        self::assertNull($order->creationDateTime);
        self::assertNotNull($order->riskInquiry);
        self::assertSame(PaymentsDecisionPaymentsDecision::Approve, $order->riskInquiry->decision);
        self::assertSame(65.4, $order->riskInquiry->omniscore);
    }
}
