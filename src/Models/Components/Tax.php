<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Tax
{
    /**
     * A boolean indicating whether the order is taxable (true) or not (false).
     *
     * @var ?bool $isTaxable
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isTaxable')]
    public ?bool $isTaxable = null;

    /**
     * The country code of the taxable country in the ISO-3166 format.
     *
     * @var ?string $taxableCountryCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('taxableCountryCode')]
    public ?string $taxableCountryCode = null;

    /**
     * The amount that was charged in taxes for this order in the currency's lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
     *
     * @var ?string $taxAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('taxAmount')]
    public ?string $taxAmount = null;

    /**
     * The amount that was charged in out-of-state taxes for this order in the currency's lowest denomination. This amount should be included in the taxAmount property. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
     *
     * @var ?string $outOfStateTaxAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('outOfStateTaxAmount')]
    public ?string $outOfStateTaxAmount = null;

    /**
     * @param  ?bool  $isTaxable
     * @param  ?string  $taxableCountryCode
     * @param  ?string  $taxAmount
     * @param  ?string  $outOfStateTaxAmount
     * @phpstan-pure
     */
    public function __construct(?bool $isTaxable = null, ?string $taxableCountryCode = null, ?string $taxAmount = null, ?string $outOfStateTaxAmount = null)
    {
        $this->isTaxable = $isTaxable;
        $this->taxableCountryCode = $taxableCountryCode;
        $this->taxAmount = $taxAmount;
        $this->outOfStateTaxAmount = $outOfStateTaxAmount;
    }
}
