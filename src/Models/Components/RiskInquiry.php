<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class RiskInquiry
{
    /**
     *
     * @var ?\Kount\Models\Components\PaymentsDecisionPaymentsDecision $decision
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('decision')]
    public ?PaymentsDecisionPaymentsDecision $decision = null;

    /**
     * A number between 0 and 100 indicating the machine-learning model's evaluation of the transaction risk. The higher the score, the safer the transaction was evaluated to be.
     *
     * @var ?float $omniscore
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('omniscore')]
    public ?float $omniscore = null;

    /**
     *
     * @var ?\Kount\Models\Components\V2Persona $persona
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('persona')]
    public ?V2Persona $persona = null;

    /**
     *
     * @var ?\Kount\Models\Components\CommerceorchestratorV2Device $device
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('device')]
    public ?CommerceorchestratorV2Device $device = null;

    /**
     *
     * @var ?\Kount\Models\Components\V2SegmentExecuted $segmentExecuted
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('segmentExecuted')]
    public ?V2SegmentExecuted $segmentExecuted = null;

    /**
     *
     * @var ?\Kount\Models\Components\V2InsightsResponse $email
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('email')]
    public ?V2InsightsResponse $email = null;

    /**
     *
     * @var ?\Kount\Models\Components\PolicyManagement $policyManagement
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('policyManagement')]
    public ?PolicyManagement $policyManagement = null;

    /**
     * Customer defined codes to explain transaction history.
     *
     * @var ?string $reasonCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reasonCode')]
    public ?string $reasonCode = null;

    /**
     * @param  ?\Kount\Models\Components\PaymentsDecisionPaymentsDecision  $decision
     * @param  ?float  $omniscore
     * @param  ?\Kount\Models\Components\V2Persona  $persona
     * @param  ?\Kount\Models\Components\CommerceorchestratorV2Device  $device
     * @param  ?\Kount\Models\Components\V2SegmentExecuted  $segmentExecuted
     * @param  ?\Kount\Models\Components\V2InsightsResponse  $email
     * @param  ?\Kount\Models\Components\PolicyManagement  $policyManagement
     * @param  ?string  $reasonCode
     * @phpstan-pure
     */
    public function __construct(?PaymentsDecisionPaymentsDecision $decision = null, ?float $omniscore = null, ?V2Persona $persona = null, ?CommerceorchestratorV2Device $device = null, ?V2SegmentExecuted $segmentExecuted = null, ?V2InsightsResponse $email = null, ?PolicyManagement $policyManagement = null, ?string $reasonCode = null)
    {
        $this->decision = $decision;
        $this->omniscore = $omniscore;
        $this->persona = $persona;
        $this->device = $device;
        $this->segmentExecuted = $segmentExecuted;
        $this->email = $email;
        $this->policyManagement = $policyManagement;
        $this->reasonCode = $reasonCode;
    }
}
