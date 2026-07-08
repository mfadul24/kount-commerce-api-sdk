<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetOrderResponseRefund
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('isRefund')]
        public ?bool $isRefund = null,
        #[SerializedName('refundDateTime')]
        public ?string $refundDateTime = null,
        #[SerializedName('refundAmount')]
        public ?int $refundAmount = null,
        #[SerializedName('currency')]
        public ?string $currency = null
    ) {
    }
}
