<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPayment
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * Indicates the brand of card (i.e., the card network) that the transaction occurred on. Must be one of these enumerated values:
         *
         * americanexpress
         * discover
         * legacy
         * mastercard
         * visa
         */
        #[SerializedName('cardBrand')]
        public ?string $cardBrand = null,
        #[SerializedName('type')]
        public ?string $type = null,
        #[SerializedName('paymentToken')]
        public ?string $paymentToken = null,
        #[SerializedName('bin')]
        public ?string $bin = null,
        #[SerializedName('last4')]
        public ?string $last4 = null,
        #[SerializedName('issuingOrganization')]
        public ?string $issuingOrganization = null,
        #[SerializedName('expirationMonth')]
        public ?int $expirationMonth = null,
        #[SerializedName('expirationYear')]
        public ?int $expirationYear = null
    ) {
    }
}
