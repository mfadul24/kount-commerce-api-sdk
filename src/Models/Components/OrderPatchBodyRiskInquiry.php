<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyRiskInquiry
{
    /**
     *
     * @var ?\Kount\Models\Components\PaymentsDecisionPaymentsDecision $decision
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('decision')]
    public ?PaymentsDecisionPaymentsDecision $decision = null;

    /**
     *
     * @var ?string $reasonCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reasonCode')]
    public ?string $reasonCode = null;

    /**
     * @param  ?\Kount\Models\Components\PaymentsDecisionPaymentsDecision  $decision
     * @param  ?string  $reasonCode
     * @phpstan-pure
     */
    public function __construct(?PaymentsDecisionPaymentsDecision $decision = null, ?string $reasonCode = null)
    {
        $this->decision = $decision;
        $this->reasonCode = $reasonCode;
    }
}
