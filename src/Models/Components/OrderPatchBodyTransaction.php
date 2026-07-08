<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBodyTransaction
{
    /**
     * @param ?array<OrderPatchBodyReversals> $reversals
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('transactionId')]
        public ?string $transactionId = null,
        #[SerializedName('payment')]
        public ?K360commonV1Payment $payment = null,
        #[SerializedName('authorizationStatus')]
        public ?OrderPatchBodyAuthorizationStatus $authorizationStatus = null,
        #[SerializedName('processorMerchantId')]
        public ?string $processorMerchantId = null,
        /**
         * $reversals
         */
        #[SerializedName('reversals')]
        public ?array $reversals = null,
        #[SerializedName('acquisitionDate')]
        public ?string $acquisitionDate = null
    ) {
    }
}
