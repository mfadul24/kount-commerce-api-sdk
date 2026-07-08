<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBodyFulfillment
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * Unique identifier of the fulfillment that is being updated.
         */
        #[SerializedName('fulfillmentId')]
        public ?string $fulfillmentId = null,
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
         */
        #[SerializedName('status')]
        public ?string $status = null,
        /**
         * A string containing the URL the customer needs to visit to retrieve the digital good. For example: "https://example.com/digitalgood/1213901281290"
         */
        #[SerializedName('accessUrl')]
        public ?string $accessUrl = null,
        #[SerializedName('shipping')]
        public ?K360commonV1Shipping $shipping = null,
        /**
         * Indicates whether a digital purchase has been fulfilled (i.e.: downloaded (true) or not (false)).
         */
        #[SerializedName('digitalDownloaded')]
        public ?bool $digitalDownloaded = null,
        /**
         * The IP address of the device that was used to download the digital purchase in dotted decimal notation as identified by the customer/merchant.
         */
        #[SerializedName('downloadDeviceIp')]
        public ?string $downloadDeviceIp = null,
        #[SerializedName('merchantFulfillmentId')]
        public ?string $merchantFulfillmentId = null
    ) {
    }
}
