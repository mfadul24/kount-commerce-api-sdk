<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Credit
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * A merchant-defined identifier for the type of credit that was applied.
         */
        #[SerializedName('creditType')]
        public ?string $creditType = null,
        /**
         * The amount of the total order that was paid for through a credit in the currency's lowest denomination. This amount should be included in the taxAmount property. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('amount')]
        public ?string $amount = null,
        /**
         * The three-letter ISO-4217 code of the currency used in the promotional credit. If a code is not provided, it defaults to "USD". If the credit is in a non-monetary format (e.g.: loyalty points), the value of this property should be "XXX" (no currency).
         */
        #[SerializedName('currency')]
        public ?string $currency = null
    ) {
    }
}
