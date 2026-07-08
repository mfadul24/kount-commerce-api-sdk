<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class K360commonV1Address
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The first line of the address.
         */
        #[SerializedName('line1')]
        public ?string $line1 = null,
        /**
         * The second line of the address.
         */
        #[SerializedName('line2')]
        public ?string $line2 = null,
        /**
         * The city of the address.
         */
        #[SerializedName('city')]
        public ?string $city = null,
        /**
         * The state or province of the address.
         */
        #[SerializedName('region')]
        public ?string $region = null,
        /**
         * The country code of the address in the ISO-3166 format.
         */
        #[SerializedName('countryCode')]
        public ?string $countryCode = null,
        /**
         * The postal code of the address.
         */
        #[SerializedName('postalCode')]
        public ?string $postalCode = null
    ) {
    }
}
