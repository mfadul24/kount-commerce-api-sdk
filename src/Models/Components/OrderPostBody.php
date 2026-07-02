<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPostBody
{
    /**
     * The merchant-provided unique identifier for this order. Uniqueness for this property is not enforced.
     *
     * @var string $merchantOrderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantOrderId')]
    public string $merchantOrderId;

    /**
     * Unique identifier of the website or app from where the order originated.
     *
     * @var ?string $channel
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('channel')]
    public ?string $channel = null;

    /**
     * Unique identifier for the customer's end-user's session on the site/app. Must be the same session ID used in the device data collection from the client-side Kount SDK. Uniqueness for this property is not enforced, but customers should provide unique values.
     *
     * @var ?string $deviceSessionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('deviceSessionId')]
    public ?string $deviceSessionId = null;

    /**
     * The date and time that the order was placed.
     *
     * @var ?\DateTime $creationDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('creationDateTime')]
    public ?\DateTime $creationDateTime = null;

    /**
     * The customer/merchant's end-user's IPv4 address (in dotted decimal notation), as identified by the customer/merchant.
     *
     * @var ?string $userIp
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('userIp')]
    public ?string $userIp = null;

    /**
     *
     * @var ?\Kount\Models\Components\Account $account
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('account')]
    public ?Account $account = null;

    /**
     * Shopping cart data array of objects representing each item (separate SKU with quantity) in the order.
     *
     * @var ?array<\Kount\Models\Components\V1Item> $items
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('items')]
    public ?array $items = null;

    /**
     * An array of data properties about the fulfillment of the order.
     *
     * @var ?array<\Kount\Models\Components\Fulfillment> $fulfillment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fulfillment')]
    public ?array $fulfillment = null;

    /**
     * An array containing the properties of the payment transactions made for the order.
     *
     * @var ?array<\Kount\Models\Components\K360commonV1Transaction> $transactions
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactions')]
    public ?array $transactions = null;

    /**
     * An array containing all of the promotions applied to this order.
     *
     * @var ?array<\Kount\Models\Components\Promotion> $promotions
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('promotions')]
    public ?array $promotions = null;

    /**
     *
     * @var ?\Kount\Models\Components\Loyalty $loyalty
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('loyalty')]
    public ?Loyalty $loyalty = null;

    /**
     * Merchant-defined custom fields. Each key is the custom field's name as a string (max length: 32 characters). Each value is the custom field’s value as a date, boolean, string (max length: 256 characters), or number. Supported date format is RFC 3339 (ex: 2023-03-30T15:41:58Z). No object or array values are allowed. Pass null instead of an empty array (an empty array would serialize as a JSON array, not an object).
     *
     * @var ?array<string, bool|int|float|string> $customFields
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('customFields')]
    public ?array $customFields = null;

    /**
     * The Merchant Category Code assigned to the merchant that classifies the into specific categories based on the type of business, trade or services supplied in the ISO 18245 format.
     *
     * @var ?int $merchantCategoryCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantCategoryCode')]
    public ?int $merchantCategoryCode = null;

    /**
     *
     * @var ?\Kount\Models\Components\Merchant $merchant
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchant')]
    public ?Merchant $merchant = null;

    /**
     *
     * @var ?\Kount\Models\Components\Advertising $advertising
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('advertising')]
    public ?Advertising $advertising = null;

    /**
     *
     * @var ?\Kount\Models\Components\Links $links
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('links')]
    public ?Links $links = null;

    /**
     *
     * @var ?\Kount\Models\Components\OrderPostBodyRiskInquiry $riskInquiry
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('riskInquiry')]
    public ?OrderPostBodyRiskInquiry $riskInquiry = null;

    /**
     * @param  string  $merchantOrderId
     * @param  ?string  $channel
     * @param  ?string  $deviceSessionId
     * @param  ?\DateTime  $creationDateTime
     * @param  ?string  $userIp
     * @param  ?\Kount\Models\Components\Account  $account
     * @param  ?array<\Kount\Models\Components\V1Item>  $items
     * @param  ?array<\Kount\Models\Components\Fulfillment>  $fulfillment
     * @param  ?array<\Kount\Models\Components\K360commonV1Transaction>  $transactions
     * @param  ?array<\Kount\Models\Components\Promotion>  $promotions
     * @param  ?\Kount\Models\Components\Loyalty  $loyalty
     * @param  ?array<string, bool|int|float|string>  $customFields
     * @param  ?int  $merchantCategoryCode
     * @param  ?\Kount\Models\Components\Merchant  $merchant
     * @param  ?\Kount\Models\Components\Advertising  $advertising
     * @param  ?\Kount\Models\Components\Links  $links
     * @param  ?\Kount\Models\Components\OrderPostBodyRiskInquiry  $riskInquiry
     * @phpstan-pure
     */
    public function __construct(string $merchantOrderId, ?string $channel = null, ?string $deviceSessionId = null, ?\DateTime $creationDateTime = null, ?string $userIp = null, ?Account $account = null, ?array $items = null, ?array $fulfillment = null, ?array $transactions = null, ?array $promotions = null, ?Loyalty $loyalty = null, ?array $customFields = null, ?int $merchantCategoryCode = null, ?Merchant $merchant = null, ?Advertising $advertising = null, ?Links $links = null, ?OrderPostBodyRiskInquiry $riskInquiry = null)
    {
        $this->merchantOrderId = $merchantOrderId;
        $this->channel = $channel;
        $this->deviceSessionId = $deviceSessionId;
        $this->creationDateTime = $creationDateTime;
        $this->userIp = $userIp;
        $this->account = $account;
        $this->items = $items;
        $this->fulfillment = $fulfillment;
        $this->transactions = $transactions;
        $this->promotions = $promotions;
        $this->loyalty = $loyalty;
        $this->customFields = $customFields;
        $this->merchantCategoryCode = $merchantCategoryCode;
        $this->merchant = $merchant;
        $this->advertising = $advertising;
        $this->links = $links;
        $this->riskInquiry = $riskInquiry;
    }
}
