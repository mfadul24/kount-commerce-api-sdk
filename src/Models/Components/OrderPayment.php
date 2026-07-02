<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPayment
{
    /**
     * Indicates the brand of card (i.e., the card network) that the transaction occurred on. Must be one of these enumerated values:
     *
     * americanexpress
     * discover
     * legacy
     * mastercard
     * visa
     *
     * @var ?string $cardBrand
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('cardBrand')]
    public ?string $cardBrand = null;

    /**
     *
     * @var ?string $type
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('type')]
    public ?string $type = null;

    /**
     *
     * @var ?string $paymentToken
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('paymentToken')]
    public ?string $paymentToken = null;

    /**
     *
     * @var ?string $bin
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('bin')]
    public ?string $bin = null;

    /**
     *
     * @var ?string $last4
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('last4')]
    public ?string $last4 = null;

    /**
     *
     * @var ?string $issuingOrganization
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('issuingOrganization')]
    public ?string $issuingOrganization = null;

    /**
     *
     * @var ?int $expirationMonth
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('expirationMonth')]
    public ?int $expirationMonth = null;

    /**
     *
     * @var ?int $expirationYear
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('expirationYear')]
    public ?int $expirationYear = null;

    /**
     * @param  ?string  $cardBrand
     * @param  ?string  $type
     * @param  ?string  $paymentToken
     * @param  ?string  $bin
     * @param  ?string  $last4
     * @param  ?string  $issuingOrganization
     * @param  ?int  $expirationMonth
     * @param  ?int  $expirationYear
     * @phpstan-pure
     */
    public function __construct(?string $cardBrand = null, ?string $type = null, ?string $paymentToken = null, ?string $bin = null, ?string $last4 = null, ?string $issuingOrganization = null, ?int $expirationMonth = null, ?int $expirationYear = null)
    {
        $this->cardBrand = $cardBrand;
        $this->type = $type;
        $this->paymentToken = $paymentToken;
        $this->bin = $bin;
        $this->last4 = $last4;
        $this->issuingOrganization = $issuingOrganization;
        $this->expirationMonth = $expirationMonth;
        $this->expirationYear = $expirationYear;
    }
}
