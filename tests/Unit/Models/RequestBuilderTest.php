<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Models;

use Kount\Models\Components\Account;
use Kount\Models\Components\BatchUpdateReversalsRequest;
use Kount\Models\Components\Item;
use Kount\Models\Components\OrderPatchBody;
use Kount\Models\Components\OrderPatchBodyTransaction;
use Kount\Models\Components\OrderPostBody;
use Kount\Models\Components\ReversalsUpdate;
use Kount\Serialization\SerializerFactory;
use PHPUnit\Framework\TestCase;

/**
 * The fluent `for()`/`create()`/`with*`/`add*` helpers on the request roots
 * must produce objects that serialize identically to the positional/named
 * constructor path — they are sugar, not a second code path.
 */
final class RequestBuilderTest extends TestCase
{
    public function testOrderPostBodyBuilderMatchesConstructor(): void
    {
        $account = new Account(id: 'ACCT-1');

        $fluent = OrderPostBody::for('ORDER-4711')
            ->withDeviceSession('sess-1')
            ->withAccount($account)
            ->addItem(new Item(name: 'Widget', quantity: 2))
            ->addItem(new Item(name: 'Gadget', quantity: 1))
            ->withCustomField('tier', 'gold')
            ->withCustomField('vip', true);

        $constructed = new OrderPostBody(
            merchantOrderId: 'ORDER-4711',
            deviceSessionId: 'sess-1',
            account: $account,
            items: [
                new Item(name: 'Widget', quantity: 2),
                new Item(name: 'Gadget', quantity: 1),
            ],
            customFields: [
                'tier' => 'gold',
                'vip' => true,
            ],
        );

        $serializer = SerializerFactory::create();
        self::assertSame(
            $serializer->serialize($constructed, 'json'),
            $serializer->serialize($fluent, 'json'),
        );
    }

    public function testForSetsOnlyTheRequiredField(): void
    {
        $body = OrderPostBody::for('ORDER-1');

        self::assertSame('ORDER-1', $body->merchantOrderId);
        self::assertNull($body->deviceSessionId);
        self::assertNull($body->items);
    }

    public function testAddItemAppendsInOrder(): void
    {
        $body = OrderPostBody::for('ORDER-1')
            ->addItem(new Item(name: 'first'))
            ->addItem(new Item(name: 'second'));

        self::assertNotNull($body->items);
        self::assertCount(2, $body->items);
        self::assertSame('first', $body->items[0]->name);
        self::assertSame('second', $body->items[1]->name);
    }

    public function testOrderPatchBodyBuilderMatchesConstructor(): void
    {
        $fluent = OrderPatchBody::create()
            ->withMerchantOrderId('ORDER-4711')
            ->addTransaction(new OrderPatchBodyTransaction(transactionId: 'TX-1'));

        $constructed = new OrderPatchBody(
            merchantOrderId: 'ORDER-4711',
            transactions: [new OrderPatchBodyTransaction(transactionId: 'TX-1')],
        );

        $serializer = SerializerFactory::create();
        self::assertSame(
            $serializer->serialize($constructed, 'json'),
            $serializer->serialize($fluent, 'json'),
        );
    }

    public function testBatchReversalsBuilderMatchesConstructor(): void
    {
        $fluent = BatchUpdateReversalsRequest::create()
            ->addReversalsUpdate(new ReversalsUpdate(orderId: 'O-1'))
            ->addReversalsUpdate(new ReversalsUpdate(orderId: 'O-2'));

        $constructed = new BatchUpdateReversalsRequest(
            reversalsUpdates: [
                new ReversalsUpdate(orderId: 'O-1'),
                new ReversalsUpdate(orderId: 'O-2'),
            ],
        );

        $serializer = SerializerFactory::create();
        self::assertSame(
            $serializer->serialize($constructed, 'json'),
            $serializer->serialize($fluent, 'json'),
        );
    }
}
