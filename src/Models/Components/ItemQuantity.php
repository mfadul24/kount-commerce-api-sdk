<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ItemQuantity
{
    /**
     * The unique identifier of the item that was specified in the `items` property of this order that was paid for in this transaction.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * The quantity of this item that were paid for in this transaction.
     *
     * @var ?int $quantity
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('quantity')]
    public ?int $quantity = null;

    /**
     * @param  ?string  $id
     * @param  ?int  $quantity
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?int $quantity = null)
    {
        $this->id = $id;
        $this->quantity = $quantity;
    }
}
