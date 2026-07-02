<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Fulfillment
{
    /**
     * A string from an enumeration of types of fulfillment.
     *
     * Types: "SHIPPED", "DIGITAL", "STORE_PICK_UP", "LOCAL_DELIVERY", "STORE_DRIVE_UP", "IN_PERSON"
     * Fulfillment Classes: All
     *
     * @var ?string $type
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('type')]
    public ?string $type = null;

    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Shipping $shipping
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('shipping')]
    public ?K360commonV1Shipping $shipping = null;

    /**
     *
     * @var ?\Kount\Models\Components\Person $recipientPerson
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('recipientPerson')]
    public ?Person $recipientPerson = null;

    /**
     * An array of objects with and ID and quantity for each item.
     *
     * @var ?array<\Kount\Models\Components\ItemQuantity> $items
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('items')]
    public ?array $items = null;

    /**
     * A string of an enumeration of statuses of the current status of the fulfillment.
     *
     * PENDING – Awaiting fulfillment info
     * UNFULFILLED – In progress, but not shipped
     * ON_HOLD – Waiting on upsell opportunities
     * FULFILLED – Shipped (formerly SUCCESSFUL)
     * SCHEDULED – Waiting for release (e.g.: prepaid subscriptions)
     * PARTIALLY_FULFILLED – Portion is shipped
     * DELAYED – Delayed
     * CANCELED – Canceled
     *
     * @var ?string $status
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('status')]
    public ?string $status = null;

    /**
     * A string containing the URL the customer needs to visit to retrieve the digital good.
     *
     * Fulfillment Classes: DIGITAL
     *
     * @var ?string $accessUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('accessUrl')]
    public ?string $accessUrl = null;

    /**
     *
     * @var ?\Kount\Models\Components\Store $store
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('store')]
    public ?Store $store = null;

    /**
     * The merchant-provided unique identifier for this fulfillment. Uniqueness for this property is not enforced.
     *
     * @var ?string $merchantFulfillmentId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantFulfillmentId')]
    public ?string $merchantFulfillmentId = null;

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
     * @param  ?string  $type
     * @param  ?\Kount\Models\Components\K360commonV1Shipping  $shipping
     * @param  ?\Kount\Models\Components\Person  $recipientPerson
     * @param  ?array<\Kount\Models\Components\ItemQuantity>  $items
     * @param  ?string  $status
     * @param  ?string  $accessUrl
     * @param  ?\Kount\Models\Components\Store  $store
     * @param  ?string  $merchantFulfillmentId
     * @param  ?bool  $digitalDownloaded
     * @param  ?string  $downloadDeviceIp
     * @phpstan-pure
     */
    public function __construct(?string $type = null, ?K360commonV1Shipping $shipping = null, ?Person $recipientPerson = null, ?array $items = null, ?string $status = null, ?string $accessUrl = null, ?Store $store = null, ?string $merchantFulfillmentId = null, ?bool $digitalDownloaded = null, ?string $downloadDeviceIp = null)
    {
        $this->type = $type;
        $this->shipping = $shipping;
        $this->recipientPerson = $recipientPerson;
        $this->items = $items;
        $this->status = $status;
        $this->accessUrl = $accessUrl;
        $this->store = $store;
        $this->merchantFulfillmentId = $merchantFulfillmentId;
        $this->digitalDownloaded = $digitalDownloaded;
        $this->downloadDeviceIp = $downloadDeviceIp;
    }
}
