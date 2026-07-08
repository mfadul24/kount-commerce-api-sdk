<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ItemQuantity
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The unique identifier of the item that was specified in the `items` property of this order that was paid for in this transaction.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * The quantity of this item that were paid for in this transaction.
         */
        #[SerializedName('quantity')]
        public ?int $quantity = null
    ) {
    }
}
