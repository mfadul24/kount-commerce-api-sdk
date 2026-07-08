<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetOrderResponseOrder
{
    /**
     * @param ?array<V1Item> $items
     * @param ?array<Fulfillment> $fulfillment
     * @param ?array<K360commonV1Transaction> $transactions
     * @param ?array<Promotion> $promotions
     * @param  ?array<string, bool|int|float|string>  $customFields
     * @param ?array<Note> $notes
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('orderId')]
        public ?string $orderId = null,
        #[SerializedName('merchantOrderId')]
        public ?string $merchantOrderId = null,
        #[SerializedName('channel')]
        public ?string $channel = null,
        #[SerializedName('deviceSessionId')]
        public ?string $deviceSessionId = null,
        #[SerializedName('creationDateTime')]
        public ?string $creationDateTime = null,
        #[SerializedName('userIp')]
        public ?string $userIp = null,
        #[SerializedName('account')]
        public ?Account $account = null,
        /**
         * $items
         */
        #[SerializedName('items')]
        public ?array $items = null,
        /**
         * $fulfillment
         */
        #[SerializedName('fulfillment')]
        public ?array $fulfillment = null,
        /**
         * $transactions
         */
        #[SerializedName('transactions')]
        public ?array $transactions = null,
        /**
         * $promotions
         */
        #[SerializedName('promotions')]
        public ?array $promotions = null,
        #[SerializedName('loyalty')]
        public ?Loyalty $loyalty = null,
        /**
         * Merchant-defined custom fields (arbitrary keys, scalar values).
         */
        #[SerializedName('customFields')]
        public ?array $customFields = null,
        #[SerializedName('riskInquiry')]
        public ?RiskInquiry $riskInquiry = null,
        #[SerializedName('assignedAgent')]
        public ?AgentAlt $assignedAgent = null,
        #[SerializedName('reversals')]
        public ?GetOrderResponseReversals $reversals = null,
        /**
         * $notes
         */
        #[SerializedName('notes')]
        public ?array $notes = null,
        #[SerializedName('merchantCategoryCode')]
        public ?int $merchantCategoryCode = null,
        #[SerializedName('merchant')]
        public ?Merchant $merchant = null,
        #[SerializedName('advertising')]
        public ?Advertising $advertising = null,
        #[SerializedName('links')]
        public ?Links $links = null,
        #[SerializedName('sourceCrm')]
        public ?SourceCrm $sourceCrm = null
    ) {
    }
}
