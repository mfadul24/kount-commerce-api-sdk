<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class GetOrderResponseOrder
{
    /**
     *
     * @var ?string $orderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('orderId')]
    public ?string $orderId = null;

    /**
     *
     * @var ?string $merchantOrderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantOrderId')]
    public ?string $merchantOrderId = null;

    /**
     *
     * @var ?string $channel
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('channel')]
    public ?string $channel = null;

    /**
     *
     * @var ?string $deviceSessionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('deviceSessionId')]
    public ?string $deviceSessionId = null;

    /**
     *
     * @var ?string $creationDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('creationDateTime')]
    public ?string $creationDateTime = null;

    /**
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
     * $items
     *
     * @var ?array<\Kount\Models\Components\V1Item> $items
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('items')]
    public ?array $items = null;

    /**
     * $fulfillment
     *
     * @var ?array<\Kount\Models\Components\Fulfillment> $fulfillment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fulfillment')]
    public ?array $fulfillment = null;

    /**
     * $transactions
     *
     * @var ?array<\Kount\Models\Components\K360commonV1Transaction> $transactions
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactions')]
    public ?array $transactions = null;

    /**
     * $promotions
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
     * Merchant-defined custom fields (arbitrary keys, scalar values).
     *
     * @var ?array<string, bool|int|float|string> $customFields
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('customFields')]
    public ?array $customFields = null;

    /**
     *
     * @var ?\Kount\Models\Components\RiskInquiry $riskInquiry
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('riskInquiry')]
    public ?RiskInquiry $riskInquiry = null;

    /**
     *
     * @var ?\Kount\Models\Components\AgentAlt $assignedAgent
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('assignedAgent')]
    public ?AgentAlt $assignedAgent = null;

    /**
     *
     * @var ?\Kount\Models\Components\GetOrderResponseReversals $reversals
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reversals')]
    public ?GetOrderResponseReversals $reversals = null;

    /**
     * $notes
     *
     * @var ?array<\Kount\Models\Components\Note> $notes
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('notes')]
    public ?array $notes = null;

    /**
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
     * @var ?\Kount\Models\Components\SourceCrm $sourceCrm
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('sourceCrm')]
    public ?SourceCrm $sourceCrm = null;

    /**
     * @param  ?string  $orderId
     * @param  ?string  $merchantOrderId
     * @param  ?string  $channel
     * @param  ?string  $deviceSessionId
     * @param  ?string  $creationDateTime
     * @param  ?string  $userIp
     * @param  ?\Kount\Models\Components\Account  $account
     * @param  ?array<\Kount\Models\Components\V1Item>  $items
     * @param  ?array<\Kount\Models\Components\Fulfillment>  $fulfillment
     * @param  ?array<\Kount\Models\Components\K360commonV1Transaction>  $transactions
     * @param  ?array<\Kount\Models\Components\Promotion>  $promotions
     * @param  ?\Kount\Models\Components\Loyalty  $loyalty
     * @param  ?array<string, bool|int|float|string>  $customFields
     * @param  ?\Kount\Models\Components\RiskInquiry  $riskInquiry
     * @param  ?\Kount\Models\Components\AgentAlt  $assignedAgent
     * @param  ?\Kount\Models\Components\GetOrderResponseReversals  $reversals
     * @param  ?array<\Kount\Models\Components\Note>  $notes
     * @param  ?int  $merchantCategoryCode
     * @param  ?\Kount\Models\Components\Merchant  $merchant
     * @param  ?\Kount\Models\Components\Advertising  $advertising
     * @param  ?\Kount\Models\Components\Links  $links
     * @param  ?\Kount\Models\Components\SourceCrm  $sourceCrm
     * @phpstan-pure
     */
    public function __construct(?string $orderId = null, ?string $merchantOrderId = null, ?string $channel = null, ?string $deviceSessionId = null, ?string $creationDateTime = null, ?string $userIp = null, ?Account $account = null, ?array $items = null, ?array $fulfillment = null, ?array $transactions = null, ?array $promotions = null, ?Loyalty $loyalty = null, ?array $customFields = null, ?RiskInquiry $riskInquiry = null, ?AgentAlt $assignedAgent = null, ?GetOrderResponseReversals $reversals = null, ?array $notes = null, ?int $merchantCategoryCode = null, ?Merchant $merchant = null, ?Advertising $advertising = null, ?Links $links = null, ?SourceCrm $sourceCrm = null)
    {
        $this->orderId = $orderId;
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
        $this->riskInquiry = $riskInquiry;
        $this->assignedAgent = $assignedAgent;
        $this->reversals = $reversals;
        $this->notes = $notes;
        $this->merchantCategoryCode = $merchantCategoryCode;
        $this->merchant = $merchant;
        $this->advertising = $advertising;
        $this->links = $links;
        $this->sourceCrm = $sourceCrm;
    }
}
