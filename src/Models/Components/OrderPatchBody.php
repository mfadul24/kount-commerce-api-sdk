<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBody
{
    /**
     *
     * @var ?string $merchantOrderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantOrderId')]
    public ?string $merchantOrderId = null;

    /**
     *
     * @var ?string $deviceSessionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('deviceSessionId')]
    public ?string $deviceSessionId = null;

    /**
     *
     * @var ?\Kount\Models\Components\OrderPatchBodyRiskInquiry $riskInquiry
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('riskInquiry')]
    public ?OrderPatchBodyRiskInquiry $riskInquiry = null;

    /**
     * $transactions
     *
     * @var ?array<\Kount\Models\Components\OrderPatchBodyTransaction> $transactions
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactions')]
    public ?array $transactions = null;

    /**
     * $fulfillment
     *
     * @var ?array<\Kount\Models\Components\OrderPatchBodyFulfillment> $fulfillment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fulfillment')]
    public ?array $fulfillment = null;

    /**
     *
     * @var ?\Kount\Models\Components\Merchant $merchant
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchant')]
    public ?Merchant $merchant = null;

    /**
     * $items
     *
     * @var ?array<\Kount\Models\Components\OrderPatchBodyItems> $items
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('items')]
    public ?array $items = null;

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
     * @var ?string $userIp
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('userIp')]
    public ?string $userIp = null;

    /**
     * The Merchant Category Code assigned to the merchant that classifies specific categories based on the type of business, trade or services supplied in the ISO 18245 format.
     *
     * @var ?int $merchantCategoryCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantCategoryCode')]
    public ?int $merchantCategoryCode = null;

    /**
     * @param  ?string  $merchantOrderId
     * @param  ?string  $deviceSessionId
     * @param  ?\Kount\Models\Components\OrderPatchBodyRiskInquiry  $riskInquiry
     * @param  ?array<\Kount\Models\Components\OrderPatchBodyTransaction>  $transactions
     * @param  ?array<\Kount\Models\Components\OrderPatchBodyFulfillment>  $fulfillment
     * @param  ?\Kount\Models\Components\Merchant  $merchant
     * @param  ?array<\Kount\Models\Components\OrderPatchBodyItems>  $items
     * @param  ?\Kount\Models\Components\Advertising  $advertising
     * @param  ?\Kount\Models\Components\Links  $links
     * @param  ?string  $userIp
     * @param  ?int  $merchantCategoryCode
     * @phpstan-pure
     */
    public function __construct(?string $merchantOrderId = null, ?string $deviceSessionId = null, ?OrderPatchBodyRiskInquiry $riskInquiry = null, ?array $transactions = null, ?array $fulfillment = null, ?Merchant $merchant = null, ?array $items = null, ?Advertising $advertising = null, ?Links $links = null, ?string $userIp = null, ?int $merchantCategoryCode = null)
    {
        $this->merchantOrderId = $merchantOrderId;
        $this->deviceSessionId = $deviceSessionId;
        $this->riskInquiry = $riskInquiry;
        $this->transactions = $transactions;
        $this->fulfillment = $fulfillment;
        $this->merchant = $merchant;
        $this->items = $items;
        $this->advertising = $advertising;
        $this->links = $links;
        $this->userIp = $userIp;
        $this->merchantCategoryCode = $merchantCategoryCode;
    }
}
