<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Tax
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * A boolean indicating whether the order is taxable (true) or not (false).
         */
        #[SerializedName('isTaxable')]
        public ?bool $isTaxable = null,
        /**
         * The country code of the taxable country in the ISO-3166 format.
         */
        #[SerializedName('taxableCountryCode')]
        public ?string $taxableCountryCode = null,
        /**
         * The amount that was charged in taxes for this order in the currency's lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('taxAmount')]
        public ?string $taxAmount = null,
        /**
         * The amount that was charged in out-of-state taxes for this order in the currency's lowest denomination. This amount should be included in the taxAmount property. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('outOfStateTaxAmount')]
        public ?string $outOfStateTaxAmount = null
    ) {
    }
}
