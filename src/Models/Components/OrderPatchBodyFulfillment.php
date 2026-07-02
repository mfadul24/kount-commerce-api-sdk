<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyFulfillment
{
    /**
     * Unique identifier of the fulfillment that is being updated.
     *
     * @var ?string $fulfillmentId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fulfillmentId')]
    public ?string $fulfillmentId = null;

    /**
     * A string of an enumeration of statuses of the current status of the fulfillment.
     *
     * Enumeration values:
     * "PENDING”
     * ”UNFULFILLED”
     * ”ON_HOLD”
     * ”FULFILLED”
     * ”SCHEDULED”
     * ”PARTIALLY_FULFILLED”
     * ”DELAYED”
     * ”CANCELED”
     *
     * @var ?string $status
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('status')]
    public ?string $status = null;

    /**
     * A string containing the URL the customer needs to visit to retrieve the digital good. For example: "https://example.com/digitalgood/1213901281290"
     *
     * @var ?string $accessUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('accessUrl')]
    public ?string $accessUrl = null;

    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Shipping $shipping
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('shipping')]
    public ?K360commonV1Shipping $shipping = null;

    /**
     * Indicates whether a digital purchase has been fulfilled (i.e.: downloaded (true) or not (false)).
     *
     * @var ?bool $digitalDownloaded
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('digitalDownloaded')]
    public ?bool $digitalDownloaded = null;

    /**
     * The IP address of the device that was used to download the digital purchase in dotted decimal notation as identified by the customer/merchant.
     *
     * @var ?string $downloadDeviceIp
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('downloadDeviceIp')]
    public ?string $downloadDeviceIp = null;

    /**
     *
     * @var ?string $merchantFulfillmentId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantFulfillmentId')]
    public ?string $merchantFulfillmentId = null;

    /**
     * @param  ?string  $fulfillmentId
     * @param  ?string  $status
     * @param  ?string  $accessUrl
     * @param  ?\Kount\Models\Components\K360commonV1Shipping  $shipping
     * @param  ?bool  $digitalDownloaded
     * @param  ?string  $downloadDeviceIp
     * @param  ?string  $merchantFulfillmentId
     * @phpstan-pure
     */
    public function __construct(?string $fulfillmentId = null, ?string $status = null, ?string $accessUrl = null, ?K360commonV1Shipping $shipping = null, ?bool $digitalDownloaded = null, ?string $downloadDeviceIp = null, ?string $merchantFulfillmentId = null)
    {
        $this->fulfillmentId = $fulfillmentId;
        $this->status = $status;
        $this->accessUrl = $accessUrl;
        $this->shipping = $shipping;
        $this->digitalDownloaded = $digitalDownloaded;
        $this->downloadDeviceIp = $downloadDeviceIp;
        $this->merchantFulfillmentId = $merchantFulfillmentId;
    }
}
