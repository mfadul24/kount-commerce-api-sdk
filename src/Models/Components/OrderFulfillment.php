<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderFulfillment
{
    /**
     *
     * @var ?string $fulfillmentId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fulfillmentId')]
    public ?string $fulfillmentId = null;

    /**
     *
     * @var ?string $merchantFulfillmentId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantFulfillmentId')]
    public ?string $merchantFulfillmentId = null;

    /**
     *
     * @var ?\Kount\Models\Components\OrderShipping $shipping
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('shipping')]
    public ?OrderShipping $shipping = null;

    /**
     *
     * @var ?string $status
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('status')]
    public ?string $status = null;

    /**
     *
     * @var ?string $accessUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('accessUrl')]
    public ?string $accessUrl = null;

    /**
     *
     * @var ?bool $digitalDownloaded
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('digitalDownloaded')]
    public ?bool $digitalDownloaded = null;

    /**
     *
     * @var ?string $downnloadDeviceIp
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('downnloadDeviceIp')]
    public ?string $downnloadDeviceIp = null;

    /**
     * @param  ?string  $fulfillmentId
     * @param  ?string  $merchantFulfillmentId
     * @param  ?\Kount\Models\Components\OrderShipping  $shipping
     * @param  ?string  $status
     * @param  ?string  $accessUrl
     * @param  ?bool  $digitalDownloaded
     * @param  ?string  $downnloadDeviceIp
     * @phpstan-pure
     */
    public function __construct(?string $fulfillmentId = null, ?string $merchantFulfillmentId = null, ?OrderShipping $shipping = null, ?string $status = null, ?string $accessUrl = null, ?bool $digitalDownloaded = null, ?string $downnloadDeviceIp = null)
    {
        $this->fulfillmentId = $fulfillmentId;
        $this->merchantFulfillmentId = $merchantFulfillmentId;
        $this->shipping = $shipping;
        $this->status = $status;
        $this->accessUrl = $accessUrl;
        $this->digitalDownloaded = $digitalDownloaded;
        $this->downnloadDeviceIp = $downnloadDeviceIp;
    }
}
