<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Store
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * A string containing the merchant-provided unique identifier for the store. Uniqueness for this property is not enforced.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * A string containing the human-readable name of the store.
         */
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('address')]
        public ?K360commonV1Address $address = null
    ) {
    }
}
