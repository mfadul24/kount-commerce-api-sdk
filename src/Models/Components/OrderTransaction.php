<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderTransaction
{
    /**
     * @param ?array<OrderPayment> $payment
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('transactionId')]
        public ?string $transactionId = null,
        #[SerializedName('merchantTransactionId')]
        public ?string $merchantTransactionId = null,
        /**
         * An object containing the properties of the specific type of payment that was used for this transaction.
         */
        #[SerializedName('payment')]
        public ?array $payment = null,
        #[SerializedName('processorMerchantId')]
        public ?string $processorMerchantId = null
    ) {
    }
}
