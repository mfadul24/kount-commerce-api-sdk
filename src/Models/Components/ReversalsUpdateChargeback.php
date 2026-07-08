<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReversalsUpdateChargeback
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('isChargeback')]
        public ?bool $isChargeback = null,
        #[SerializedName('transactionId')]
        public ?string $transactionId = null,
        #[SerializedName('reasonCode')]
        public ?string $reasonCode = null,
        #[SerializedName('cardType')]
        public ?string $cardType = null
    ) {
    }
}
