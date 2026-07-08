<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Discount
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The percentage of the total amount that was reduced due to the promotion being applied, represented as a floating point number. For example: 0.1 means 10% discounted.
         */
        #[SerializedName('percentage')]
        public ?float $percentage = null,
        /**
         * The amount that the total was reduced by due to the promotion being applied in the currency's lowest denomination. This amount should be included in the taxAmount property. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('amount')]
        public ?string $amount = null,
        /**
         * The three-letter ISO-4217 code of the currency used in the promotion’s discount. If a code is not provided, it defaults to "USD".
         */
        #[SerializedName('currency')]
        public ?string $currency = null
    ) {
    }
}
