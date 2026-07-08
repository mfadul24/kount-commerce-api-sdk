<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReversalsUpdateRefund
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('isRefund')]
        public ?bool $isRefund = null,
        #[SerializedName('transactionId')]
        public ?string $transactionId = null,
        #[SerializedName('dateTime')]
        public ?string $dateTime = null,
        #[SerializedName('amount')]
        public ?int $amount = null,
        #[SerializedName('currency')]
        public ?string $currency = null,
        #[SerializedName('gatewayReceipt')]
        public ?string $gatewayReceipt = null
    ) {
    }
}
