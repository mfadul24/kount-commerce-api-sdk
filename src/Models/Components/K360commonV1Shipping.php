<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class K360commonV1Shipping
{
    /**
     * The total amount of the shipping cost in its lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
     *
     * @var ?string $amount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('amount')]
    public ?string $amount = null;

    /**
     * The service used to deliver the order to the recipient. If the merchant fulfills the order itself, should have the value "FBM" (fulfilled by merchant).
     *
     * @var ?string $provider
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('provider')]
    public ?string $provider = null;

    /**
     * String of the tracking number from the shipping provider for shipped goods.
     *
     * @var ?string $trackingNumber
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('trackingNumber')]
    public ?string $trackingNumber = null;

    /**
     * A string from an enumeration of types of shipping methods used to deliver the goods to the recipient.
     *
     * Types: "STANDARD", "EXPRESS", "SAME_DAY", "NEXT_DAY", "SECOND_DAY"
     *
     * @var ?string $method
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('method')]
    public ?string $method = null;

    /**
     *
     * @var ?string $shippedDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('shippedDateTime')]
    public ?string $shippedDateTime = null;

    /**
     *
     * @var ?string $deliveredDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('deliveredDateTime')]
    public ?string $deliveredDateTime = null;

    /**
     * @param  ?string  $amount
     * @param  ?string  $provider
     * @param  ?string  $trackingNumber
     * @param  ?string  $method
     * @param  ?string  $shippedDateTime
     * @param  ?string  $deliveredDateTime
     * @phpstan-pure
     */
    public function __construct(?string $amount = null, ?string $provider = null, ?string $trackingNumber = null, ?string $method = null, ?string $shippedDateTime = null, ?string $deliveredDateTime = null)
    {
        $this->amount = $amount;
        $this->provider = $provider;
        $this->trackingNumber = $trackingNumber;
        $this->method = $method;
        $this->shippedDateTime = $shippedDateTime;
        $this->deliveredDateTime = $deliveredDateTime;
    }
}
