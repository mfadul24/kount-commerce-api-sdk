<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBodyReversals
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('voidedAmount')]
        public ?string $voidedAmount = null,
        #[SerializedName('voidedDateTime')]
        public ?string $voidedDateTime = null,
        #[SerializedName('refundAmount')]
        public ?string $refundAmount = null,
        #[SerializedName('rma')]
        public ?OrderPatchBodyRma $rma = null
    ) {
    }
}
