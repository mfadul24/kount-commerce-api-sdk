<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2Order
{
    /**
     * Unique identifier of the order so the order can be queried and referenced in other contexts.
     *
     * @var ?string $orderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('orderId')]
    public ?string $orderId = null;

    /**
     * The merchant-provided unique identifier for this order. Uniqueness for this property is not enforced.
     *
     * @var ?string $merchantOrderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantOrderId')]
    public ?string $merchantOrderId = null;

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
     *
     * @var ?\Kount\Models\Components\RiskInquiry $riskInquiry
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('riskInquiry')]
    public ?RiskInquiry $riskInquiry = null;

    /**
     * $transactions
     *
     * @var ?array<\Kount\Models\Components\OrderTransaction> $transactions
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactions')]
    public ?array $transactions = null;

    /**
     * $fulfillment
     *
     * @var ?array<\Kount\Models\Components\OrderFulfillment> $fulfillment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fulfillment')]
    public ?array $fulfillment = null;

    /**
     * @param  ?string  $orderId
     * @param  ?string  $merchantOrderId
     * @param  ?string  $channel
     * @param  ?string  $deviceSessionId
     * @param  ?\DateTime  $creationDateTime
     * @param  ?\Kount\Models\Components\RiskInquiry  $riskInquiry
     * @param  ?array<\Kount\Models\Components\OrderTransaction>  $transactions
     * @param  ?array<\Kount\Models\Components\OrderFulfillment>  $fulfillment
     * @phpstan-pure
     */
    public function __construct(?string $orderId = null, ?string $merchantOrderId = null, ?string $channel = null, ?string $deviceSessionId = null, ?\DateTime $creationDateTime = null, ?RiskInquiry $riskInquiry = null, ?array $transactions = null, ?array $fulfillment = null)
    {
        $this->orderId = $orderId;
        $this->merchantOrderId = $merchantOrderId;
        $this->channel = $channel;
        $this->deviceSessionId = $deviceSessionId;
        $this->creationDateTime = $creationDateTime;
        $this->riskInquiry = $riskInquiry;
        $this->transactions = $transactions;
        $this->fulfillment = $fulfillment;
    }
}
