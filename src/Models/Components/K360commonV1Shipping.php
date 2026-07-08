<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class K360commonV1Shipping
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The total amount of the shipping cost in its lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('amount')]
        public ?string $amount = null,
        /**
         * The service used to deliver the order to the recipient. If the merchant fulfills the order itself, should have the value "FBM" (fulfilled by merchant).
         */
        #[SerializedName('provider')]
        public ?string $provider = null,
        /**
         * String of the tracking number from the shipping provider for shipped goods.
         */
        #[SerializedName('trackingNumber')]
        public ?string $trackingNumber = null,
        /**
         * A string from an enumeration of types of shipping methods used to deliver the goods to the recipient.
         *
         * Types: "STANDARD", "EXPRESS", "SAME_DAY", "NEXT_DAY", "SECOND_DAY"
         */
        #[SerializedName('method')]
        public ?string $method = null,
        #[SerializedName('shippedDateTime')]
        public ?string $shippedDateTime = null,
        #[SerializedName('deliveredDateTime')]
        public ?string $deliveredDateTime = null
    ) {
    }
}
