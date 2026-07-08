<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class V2Persona
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * Number of unique payment tokens (payment methods/cards) associated with the persona.
         */
        #[SerializedName('uniqueCards')]
        public ?int $uniqueCards = null,
        /**
         * Number of unique device IDs (browsers/phones) associated with the persona.
         */
        #[SerializedName('uniqueDevices')]
        public ?int $uniqueDevices = null,
        /**
         * Number of unique email addresses associated with the persona.
         */
        #[SerializedName('uniqueEmails')]
        public ?int $uniqueEmails = null,
        /**
         * The riskiest location identified in the merchant-specific Persona cluster in the ISO-3166 format. For example, "US". This could include billing, shipping or device location.
         */
        #[SerializedName('riskiestCountry')]
        public ?string $riskiestCountry = null,
        /**
         * The sum of all approved orders authorized by the issuing bank in the merchant-specific Persona cluster in the 14 days before the order.
         */
        #[SerializedName('totalBankApprovedOrders')]
        public ?int $totalBankApprovedOrders = null,
        /**
         * The sum of all orders declined by the issuing bank in the merchant-specific Persona cluster in the 14 days before the order.
         */
        #[SerializedName('totalBankDeclinedOrders')]
        public ?int $totalBankDeclinedOrders = null,
        /**
         * The velocity of the floating 6-hour period in the 14 days before the event when the most approved and declined orders occurred in the merchant-specific Persona cluster.
         */
        #[SerializedName('maxVelocity')]
        public ?int $maxVelocity = null,
        #[SerializedName('riskiestRegion')]
        public ?string $riskiestRegion = null
    ) {
    }
}
