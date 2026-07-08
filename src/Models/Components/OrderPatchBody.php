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

    /**
     * Start an empty patch body, then chain the `with*`/`add*` helpers below.
     * Every field is optional — the order is identified by the URL, not here.
     */
    public static function create(): self
    {
        return new self();
    }

    public function withMerchantOrderId(string $merchantOrderId): self
    {
        $this->merchantOrderId = $merchantOrderId;

        return $this;
    }

    public function withDeviceSession(string $deviceSessionId): self
    {
        $this->deviceSessionId = $deviceSessionId;

        return $this;
    }

    public function withRiskInquiry(OrderPatchBodyRiskInquiry $riskInquiry): self
    {
        $this->riskInquiry = $riskInquiry;

        return $this;
    }

    public function addTransaction(OrderPatchBodyTransaction $transaction): self
    {
        $transactions = $this->transactions ?? [];
        $transactions[] = $transaction;
        $this->transactions = $transactions;

        return $this;
    }

    public function addFulfillment(OrderPatchBodyFulfillment $fulfillment): self
    {
        $entries = $this->fulfillment ?? [];
        $entries[] = $fulfillment;
        $this->fulfillment = $entries;

        return $this;
    }

    public function addItem(OrderPatchBodyItems $item): self
    {
        $items = $this->items ?? [];
        $items[] = $item;
        $this->items = $items;

        return $this;
    }

    public function withMerchant(Merchant $merchant): self
    {
        $this->merchant = $merchant;

        return $this;
    }

    public function withAdvertising(Advertising $advertising): self
    {
        $this->advertising = $advertising;

        return $this;
    }

    public function withLinks(Links $links): self
    {
        $this->links = $links;

        return $this;
    }

    public function withUserIp(string $userIp): self
    {
        $this->userIp = $userIp;

        return $this;
    }

    public function withMerchantCategoryCode(int $merchantCategoryCode): self
    {
        $this->merchantCategoryCode = $merchantCategoryCode;

        return $this;
    }
}
