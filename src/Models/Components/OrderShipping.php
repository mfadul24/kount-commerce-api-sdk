<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderShipping
{
    /**
     *
     * @var ?string $provider
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('provider')]
    public ?string $provider = null;

    /**
     *
     * @var ?string $trackingNumber
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('trackingNumber')]
    public ?string $trackingNumber = null;

    /**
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
     * @param  ?string  $provider
     * @param  ?string  $trackingNumber
     * @param  ?string  $method
     * @param  ?string  $shippedDateTime
     * @param  ?string  $deliveredDateTime
     * @phpstan-pure
     */
    public function __construct(?string $provider = null, ?string $trackingNumber = null, ?string $method = null, ?string $shippedDateTime = null, ?string $deliveredDateTime = null)
    {
        $this->provider = $provider;
        $this->trackingNumber = $trackingNumber;
        $this->method = $method;
        $this->shippedDateTime = $shippedDateTime;
        $this->deliveredDateTime = $deliveredDateTime;
    }
}
