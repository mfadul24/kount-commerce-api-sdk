<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Credit
{
    /**
     * A merchant-defined identifier for the type of credit that was applied.
     *
     * @var ?string $creditType
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('creditType')]
    public ?string $creditType = null;

    /**
     * The amount of the total order that was paid for through a credit in the currency's lowest denomination. This amount should be included in the taxAmount property. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
     *
     * @var ?string $amount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('amount')]
    public ?string $amount = null;

    /**
     * The three-letter ISO-4217 code of the currency used in the promotional credit. If a code is not provided, it defaults to "USD". If the credit is in a non-monetary format (e.g.: loyalty points), the value of this property should be "XXX" (no currency).
     *
     * @var ?string $currency
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('currency')]
    public ?string $currency = null;

    /**
     * @param  ?string  $creditType
     * @param  ?string  $amount
     * @param  ?string  $currency
     * @phpstan-pure
     */
    public function __construct(?string $creditType = null, ?string $amount = null, ?string $currency = null)
    {
        $this->creditType = $creditType;
        $this->amount = $amount;
        $this->currency = $currency;
    }
}
