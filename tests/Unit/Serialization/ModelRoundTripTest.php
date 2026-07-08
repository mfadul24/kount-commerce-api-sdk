<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Serialization;

use Kount\Models\Components\CommerceorchestratorV2Order;
use Kount\Models\Components\EvaluateOrderRiskResponse;
use Kount\Models\Components\OrderPostBody;
use Kount\Models\Components\PaymentsDecisionPaymentsDecision;
use Kount\Models\Components\V1Item;
use Kount\Serialization\SerializerFactory;
use Kount\Tests\Support\BuildsResponses;
use PHPUnit\Framework\TestCase;

/**
 * Guards the speakeasy/serializer -> symfony/serializer migration: nested
 * objects, backed enums, DateTime, array<T> item types and null-skipping
 * must all behave like the recorded API contract.
 */
final class ModelRoundTripTest extends TestCase
{
    use BuildsResponses;

    public function testDeserializesEvaluateResponseWithNestedObjectsAndEnum(): void
    {
        $response = SerializerFactory::create()->deserialize(
            $this->fixture('evaluate-success.json'),
            EvaluateOrderRiskResponse::class,
            'json',
        );

        self::assertSame('0.0.1', $response->version);

        $order = $response->order;
        self::assertNotNull($order);
        self::assertSame('0f8ki2qmxky1lu2h', $order->orderId);
        self::assertSame('M-1001', $order->merchantOrderId);

        $riskInquiry = $order->riskInquiry;
        self::assertNotNull($riskInquiry);
        self::assertSame(PaymentsDecisionPaymentsDecision::Approve, $riskInquiry->decision);
        self::assertSame(62.4, $riskInquiry->omniscore);
    }

    public function testEmptyStringDateIsDenormalizedAsNull(): void
    {
        // Kount returns "" (not null / not omitted) for creationDateTime on a
        // synchronous risk inquiry; this must hydrate as null, not throw.
        $json = (string) json_encode([
            'orderId' => '0f8ki2qmxky1lu2h',
            'creationDateTime' => '',
        ]);

        $order = SerializerFactory::create()->deserialize(
            $json,
            CommerceorchestratorV2Order::class,
            'json',
        );

        self::assertSame('0f8ki2qmxky1lu2h', $order->orderId);
        self::assertNull($order->creationDateTime);
    }

    public function testEmptyStringDateInFullEvaluateResponseSucceeds(): void
    {
        // Mirrors the raw sandbox response: a valid risk decision alongside an
        // empty-string top-level date must deserialize rather than be discarded.
        $json = (string) json_encode([
            'version' => '0.0.1',
            'order' => [
                'orderId' => '0f8ki2qmxky1lu2h',
                'creationDateTime' => '',
                'riskInquiry' => [
                    'decision' => 'APPROVE',
                    'omniscore' => 65.4,
                ],
            ],
        ]);

        $response = SerializerFactory::create()->deserialize(
            $json,
            EvaluateOrderRiskResponse::class,
            'json',
        );

        $order = $response->order;
        self::assertNotNull($order);
        self::assertNull($order->creationDateTime);
        self::assertNotNull($order->riskInquiry);
        self::assertSame(PaymentsDecisionPaymentsDecision::Approve, $order->riskInquiry->decision);
        self::assertSame(65.4, $order->riskInquiry->omniscore);
    }

    public function testNonEmptyIsoDateStillParses(): void
    {
        $json = (string) json_encode([
            'orderId' => '0f8ki2qmxky1lu2h',
            'creationDateTime' => '2026-07-02T09:30:00Z',
        ]);

        $order = SerializerFactory::create()->deserialize(
            $json,
            CommerceorchestratorV2Order::class,
            'json',
        );

        self::assertInstanceOf(\DateTime::class, $order->creationDateTime);
        self::assertSame('2026-07-02T09:30:00+00:00', $order->creationDateTime->format(\DateTimeInterface::RFC3339));
    }

    public function testSerializesRequestBodySkippingNullsAndUsingWireNames(): void
    {
        $body = new OrderPostBody(
            merchantOrderId: 'M-1001',
            deviceSessionId: 'd121cd7a6ab34a6f9fe2c85026a70bb0',
            creationDateTime: new \DateTime('2026-07-02T09:30:00+00:00'),
            items: [new V1Item(name: 'Widget', quantity: 2)],
        );

        $json = SerializerFactory::create()->serialize($body, 'json');
        $decoded = json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);

        // assertEquals ignores key order; null properties (channel, account, ...)
        // must be entirely absent from the wire format.
        self::assertEquals([
            'merchantOrderId' => 'M-1001',
            'deviceSessionId' => 'd121cd7a6ab34a6f9fe2c85026a70bb0',
            'creationDateTime' => '2026-07-02T09:30:00+00:00',
            'items' => [
                [
                    'name' => 'Widget',
                    'quantity' => 2,
                ],
            ],
        ], $decoded);
    }

    public function testCustomFieldsRoundTripAsAFreeFormJsonObject(): void
    {
        $serializer = SerializerFactory::create();

        $json = $serializer->serialize(new OrderPostBody(
            merchantOrderId: 'M-1001',
            customFields: [
                'keyNumber' => 42,
                'keyBoolean' => true,
                'keyString' => 'v',
            ],
        ), 'json');

        self::assertStringContainsString('"customFields":{"keyNumber":42,"keyBoolean":true,"keyString":"v"}', $json);

        $hydrated = $serializer->deserialize($json, OrderPostBody::class, 'json');
        self::assertSame([
            'keyNumber' => 42,
            'keyBoolean' => true,
            'keyString' => 'v',
        ], $hydrated->customFields);
    }

    public function testArrayItemTypesHydrateFromDocblocks(): void
    {
        $json = (string) json_encode([
            'merchantOrderId' => 'M-1',
            'items' => [
                [
                    'name' => 'A',
                    'quantity' => 1,
                ],
                [
                    'name' => 'B',
                    'quantity' => 3,
                ],
            ],
        ]);

        $body = SerializerFactory::create()->deserialize($json, OrderPostBody::class, 'json');

        self::assertIsArray($body->items);
        self::assertCount(2, $body->items);
        self::assertContainsOnlyInstancesOf(V1Item::class, $body->items);
        self::assertSame(3, $body->items[1]->quantity);
    }
}
