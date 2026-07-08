<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Fulfillment
{
    /**
     * @param ?array<ItemQuantity> $items
     * @phpstan-pure
     */
    public function __construct(
        /**
         * A string from an enumeration of types of fulfillment.
         *
         * Types: "SHIPPED", "DIGITAL", "STORE_PICK_UP", "LOCAL_DELIVERY", "STORE_DRIVE_UP", "IN_PERSON"
         * Fulfillment Classes: All
         */
        #[SerializedName('type')]
        public ?string $type = null,
        #[SerializedName('shipping')]
        public ?K360commonV1Shipping $shipping = null,
        #[SerializedName('recipientPerson')]
        public ?Person $recipientPerson = null,
        /**
         * An array of objects with and ID and quantity for each item.
         */
        #[SerializedName('items')]
        public ?array $items = null,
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
         */
        #[SerializedName('status')]
        public ?string $status = null,
        /**
         * A string containing the URL the customer needs to visit to retrieve the digital good.
         *
         * Fulfillment Classes: DIGITAL
         */
        #[SerializedName('accessUrl')]
        public ?string $accessUrl = null,
        #[SerializedName('store')]
        public ?Store $store = null,
        /**
         * The merchant-provided unique identifier for this fulfillment. Uniqueness for this property is not enforced.
         */
        #[SerializedName('merchantFulfillmentId')]
        public ?string $merchantFulfillmentId = null,
        /**
         * Indicates whether a digital purchase has been fulfilled (i.e.: downloaded (true) or not (false)).
         */
        #[SerializedName('digitalDownloaded')]
        public ?bool $digitalDownloaded = null,
        /**
         * The IP address of the device that was used to download the digital purchase in dotted decimal notation as identified by the customer/merchant.
         */
        #[SerializedName('downloadDeviceIp')]
        public ?string $downloadDeviceIp = null
    ) {
    }
}
