<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPostBody
{
    /**
     * @param ?array<V1Item> $items
     * @param ?array<Fulfillment> $fulfillment
     * @param ?array<K360commonV1Transaction> $transactions
     * @param ?array<Promotion> $promotions
     * @param  ?array<string, bool|int|float|string>  $customFields
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The merchant-provided unique identifier for this order. Uniqueness for this property is not enforced.
         */
        #[SerializedName('merchantOrderId')]
        public string $merchantOrderId,
        /**
         * Unique identifier of the website or app from where the order originated.
         */
        #[SerializedName('channel')]
        public ?string $channel = null,
        /**
         * Unique identifier for the customer's end-user's session on the site/app. Must be the same session ID used in the device data collection from the client-side Kount SDK. Uniqueness for this property is not enforced, but customers should provide unique values.
         */
        #[SerializedName('deviceSessionId')]
        public ?string $deviceSessionId = null,
        /**
         * The date and time that the order was placed.
         */
        #[SerializedName('creationDateTime')]
        public ?\DateTime $creationDateTime = null,
        /**
         * The customer/merchant's end-user's IPv4 address (in dotted decimal notation), as identified by the customer/merchant.
         */
        #[SerializedName('userIp')]
        public ?string $userIp = null,
        #[SerializedName('account')]
        public ?Account $account = null,
        /**
         * Shopping cart data array of objects representing each item (separate SKU with quantity) in the order.
         */
        #[SerializedName('items')]
        public ?array $items = null,
        /**
         * An array of data properties about the fulfillment of the order.
         */
        #[SerializedName('fulfillment')]
        public ?array $fulfillment = null,
        /**
         * An array containing the properties of the payment transactions made for the order.
         */
        #[SerializedName('transactions')]
        public ?array $transactions = null,
        /**
         * An array containing all of the promotions applied to this order.
         */
        #[SerializedName('promotions')]
        public ?array $promotions = null,
        #[SerializedName('loyalty')]
        public ?Loyalty $loyalty = null,
        /**
         * Merchant-defined custom fields. Each key is the custom field's name as a string (max length: 32 characters). Each value is the custom field’s value as a date, boolean, string (max length: 256 characters), or number. Supported date format is RFC 3339 (ex: 2023-03-30T15:41:58Z). No object or array values are allowed. Pass null instead of an empty array (an empty array would serialize as a JSON array, not an object).
         */
        #[SerializedName('customFields')]
        public ?array $customFields = null,
        /**
         * The Merchant Category Code assigned to the merchant that classifies the into specific categories based on the type of business, trade or services supplied in the ISO 18245 format.
         */
        #[SerializedName('merchantCategoryCode')]
        public ?int $merchantCategoryCode = null,
        #[SerializedName('merchant')]
        public ?Merchant $merchant = null,
        #[SerializedName('advertising')]
        public ?Advertising $advertising = null,
        #[SerializedName('links')]
        public ?Links $links = null,
        #[SerializedName('riskInquiry')]
        public ?OrderPostBodyRiskInquiry $riskInquiry = null
    ) {
    }
}
