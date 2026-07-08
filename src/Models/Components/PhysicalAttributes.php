<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PhysicalAttributes
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The color of the item, when there are different color options.
         */
        #[SerializedName('color')]
        public ?string $color = null,
        /**
         * The size of the item, when there are different size options
         */
        #[SerializedName('size')]
        public ?string $size = null,
        /**
         * The item's weight and units.
         */
        #[SerializedName('weight')]
        public ?string $weight = null,
        /**
         * The item's height and units.
         */
        #[SerializedName('height')]
        public ?string $height = null,
        /**
         * The item's width and units.
         */
        #[SerializedName('width')]
        public ?string $width = null,
        /**
         * The item's depth and units.
         */
        #[SerializedName('depth')]
        public ?string $depth = null
    ) {
    }
}
