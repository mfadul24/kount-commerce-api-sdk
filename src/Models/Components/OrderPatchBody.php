<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBody
{
    /**
     * @param ?array<OrderPatchBodyTransaction> $transactions
     * @param ?array<OrderPatchBodyFulfillment> $fulfillment
     * @param ?array<OrderPatchBodyItems> $items
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('merchantOrderId')]
        public ?string $merchantOrderId = null,
        #[SerializedName('deviceSessionId')]
        public ?string $deviceSessionId = null,
        #[SerializedName('riskInquiry')]
        public ?OrderPatchBodyRiskInquiry $riskInquiry = null,
        /**
         * $transactions
         */
        #[SerializedName('transactions')]
        public ?array $transactions = null,
        /**
         * $fulfillment
         */
        #[SerializedName('fulfillment')]
        public ?array $fulfillment = null,
        #[SerializedName('merchant')]
        public ?Merchant $merchant = null,
        /**
         * $items
         */
        #[SerializedName('items')]
        public ?array $items = null,
        #[SerializedName('advertising')]
        public ?Advertising $advertising = null,
        #[SerializedName('links')]
        public ?Links $links = null,
        #[SerializedName('userIp')]
        public ?string $userIp = null,
        /**
         * The Merchant Category Code assigned to the merchant that classifies specific categories based on the type of business, trade or services supplied in the ISO 18245 format.
         */
        #[SerializedName('merchantCategoryCode')]
        public ?int $merchantCategoryCode = null
    ) {
    }
}
