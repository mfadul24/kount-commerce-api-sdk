<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2Order
{
    /**
     * @param ?array<OrderTransaction> $transactions
     * @param ?array<OrderFulfillment> $fulfillment
     * @phpstan-pure
     */
    public function __construct(
        /**
         * Unique identifier of the order so the order can be queried and referenced in other contexts.
         */
        #[SerializedName('orderId')]
        public ?string $orderId = null,
        /**
         * The merchant-provided unique identifier for this order. Uniqueness for this property is not enforced.
         */
        #[SerializedName('merchantOrderId')]
        public ?string $merchantOrderId = null,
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
        #[SerializedName('riskInquiry')]
        public ?RiskInquiry $riskInquiry = null,
        /**
         * $transactions
         */
        #[SerializedName('transactions')]
        public ?array $transactions = null,
        /**
         * $fulfillment
         */
        #[SerializedName('fulfillment')]
        public ?array $fulfillment = null
    ) {
    }
}
