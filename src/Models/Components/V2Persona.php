<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class V2Persona
{
    /**
     * Number of unique payment tokens (payment methods/cards) associated with the persona.
     *
     * @var ?int $uniqueCards
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('uniqueCards')]
    public ?int $uniqueCards = null;

    /**
     * Number of unique device IDs (browsers/phones) associated with the persona.
     *
     * @var ?int $uniqueDevices
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('uniqueDevices')]
    public ?int $uniqueDevices = null;

    /**
     * Number of unique email addresses associated with the persona.
     *
     * @var ?int $uniqueEmails
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('uniqueEmails')]
    public ?int $uniqueEmails = null;

    /**
     * The riskiest location identified in the merchant-specific Persona cluster in the ISO-3166 format. For example, "US". This could include billing, shipping or device location.
     *
     * @var ?string $riskiestCountry
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('riskiestCountry')]
    public ?string $riskiestCountry = null;

    /**
     * The sum of all approved orders authorized by the issuing bank in the merchant-specific Persona cluster in the 14 days before the order.
     *
     * @var ?int $totalBankApprovedOrders
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('totalBankApprovedOrders')]
    public ?int $totalBankApprovedOrders = null;

    /**
     * The sum of all orders declined by the issuing bank in the merchant-specific Persona cluster in the 14 days before the order.
     *
     * @var ?int $totalBankDeclinedOrders
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('totalBankDeclinedOrders')]
    public ?int $totalBankDeclinedOrders = null;

    /**
     * The velocity of the floating 6-hour period in the 14 days before the event when the most approved and declined orders occurred in the merchant-specific Persona cluster.
     *
     * @var ?int $maxVelocity
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('maxVelocity')]
    public ?int $maxVelocity = null;

    /**
     *
     * @var ?string $riskiestRegion
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('riskiestRegion')]
    public ?string $riskiestRegion = null;

    /**
     * @param  ?int  $uniqueCards
     * @param  ?int  $uniqueDevices
     * @param  ?int  $uniqueEmails
     * @param  ?string  $riskiestCountry
     * @param  ?int  $totalBankApprovedOrders
     * @param  ?int  $totalBankDeclinedOrders
     * @param  ?int  $maxVelocity
     * @param  ?string  $riskiestRegion
     * @phpstan-pure
     */
    public function __construct(?int $uniqueCards = null, ?int $uniqueDevices = null, ?int $uniqueEmails = null, ?string $riskiestCountry = null, ?int $totalBankApprovedOrders = null, ?int $totalBankDeclinedOrders = null, ?int $maxVelocity = null, ?string $riskiestRegion = null)
    {
        $this->uniqueCards = $uniqueCards;
        $this->uniqueDevices = $uniqueDevices;
        $this->uniqueEmails = $uniqueEmails;
        $this->riskiestCountry = $riskiestCountry;
        $this->totalBankApprovedOrders = $totalBankApprovedOrders;
        $this->totalBankDeclinedOrders = $totalBankDeclinedOrders;
        $this->maxVelocity = $maxVelocity;
        $this->riskiestRegion = $riskiestRegion;
    }
}
