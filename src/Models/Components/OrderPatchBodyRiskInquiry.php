<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBodyRiskInquiry
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('decision')]
        public ?PaymentsDecisionPaymentsDecision $decision = null,
        #[SerializedName('reasonCode')]
        public ?string $reasonCode = null
    ) {
    }
}
