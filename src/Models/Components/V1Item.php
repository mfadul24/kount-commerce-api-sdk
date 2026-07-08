<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class V1Item
{
    /**
     * @param  ?array<string>  $descriptors
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The price of the single item in the lowest currency factor. For example, The lowest currency in USD is pennies, so $1.00 would have the value of "100". Must be a natural number including 0.
         */
        #[SerializedName('price')]
        public ?string $price = null,
        /**
         * The description of the item being purchased.
         */
        #[SerializedName('description')]
        public ?string $description = null,
        /**
         * The name of the item being purchased, typically the SKU.
         */
        #[SerializedName('name')]
        public ?string $name = null,
        /**
         * The quantity of the item being purchased.
         */
        #[SerializedName('quantity')]
        public ?int $quantity = null,
        /**
         * A high level or generalized description of the item added to the shopping cart.
         */
        #[SerializedName('category')]
        public ?string $category = null,
        /**
         * A lower-level or more specific description of the item added to the shopping cart.
         */
        #[SerializedName('subCategory')]
        public ?string $subCategory = null,
        /**
         * A boolean indicating whether the item being ordered is a physical item or a service (false), or whether it is a digital good or service (true).
         */
        #[SerializedName('isDigital')]
        public ?bool $isDigital = null,
        /**
         * A string containing the item's SKU, when available.
         */
        #[SerializedName('sku')]
        public ?string $sku = null,
        /**
         * A string containing the item's UPC code, when available.
         */
        #[SerializedName('upc')]
        public ?string $upc = null,
        /**
         * The item's brand name.
         */
        #[SerializedName('brand')]
        public ?string $brand = null,
        /**
         * The URL to the page that describes the item in the merchant's store.
         */
        #[SerializedName('url')]
        public ?string $url = null,
        /**
         * The URL to the item's thumbnail image.
         */
        #[SerializedName('imageUrl')]
        public ?string $imageUrl = null,
        #[SerializedName('physicalAttributes')]
        public ?PhysicalAttributes $physicalAttributes = null,
        /**
         * An array of keywords associated with the item.
         */
        #[SerializedName('descriptors')]
        public ?array $descriptors = null,
        /**
         * The merchant-provided unique item ID of the item in the order. Uniqueness for this property is not enforced.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * A boolean indicating whether the item being ordered is a service (true), or whether it is a digital or physical good (false).
         */
        #[SerializedName('isService')]
        public ?bool $isService = null,
        #[SerializedName('recurring')]
        public ?RecurringDetails $recurring = null,
        #[SerializedName('externalProductId')]
        public ?string $externalProductId = null
    ) {
    }
}
