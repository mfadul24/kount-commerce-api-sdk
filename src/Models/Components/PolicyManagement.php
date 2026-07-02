<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class PolicyManagement
{
    /**
     *
     * @var ?\Kount\Models\Components\PaymentsDecisionPaymentsDecision $decision
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('decision')]
    public ?PaymentsDecisionPaymentsDecision $decision = null;

    /**
     *
     * @var ?\Kount\Models\Components\PolicyManagementSetExecuted $setExecuted
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('setExecuted')]
    public ?PolicyManagementSetExecuted $setExecuted = null;

    /**
     *
     * @var ?\Kount\Models\Components\PolicyManagementSegmentExecuted $segmentExecuted
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('segmentExecuted')]
    public ?PolicyManagementSegmentExecuted $segmentExecuted = null;

    /**
     * $policiesExecuted
     *
     * @var ?array<\Kount\Models\Components\CommerceorchestratorV2PolicyExecuted> $policiesExecuted
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('policiesExecuted')]
    public ?array $policiesExecuted = null;

    /**
     * $tags
     *
     * @var ?array<string> $tags
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('tags')]
    public ?array $tags = null;

    /**
     * $tagWeights
     *
     * @var ?array<\Kount\Models\Components\PolicyManagementTagWeight> $tagWeights
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('tagWeights')]
    public ?array $tagWeights = null;

    /**
     *
     * @var ?\Kount\Models\Components\V2Set $set
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('set')]
    public ?V2Set $set = null;

    /**
     *
     * @var ?\Kount\Models\Components\V2Segment $segment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('segment')]
    public ?V2Segment $segment = null;

    /**
     * $actions
     *
     * @var ?array<\Kount\Models\Components\EvaluateEventAction> $actions
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('actions')]
    public ?array $actions = null;

    /**
     * @param  ?\Kount\Models\Components\PaymentsDecisionPaymentsDecision  $decision
     * @param  ?\Kount\Models\Components\PolicyManagementSetExecuted  $setExecuted
     * @param  ?\Kount\Models\Components\PolicyManagementSegmentExecuted  $segmentExecuted
     * @param  ?array<\Kount\Models\Components\CommerceorchestratorV2PolicyExecuted>  $policiesExecuted
     * @param  ?array<string>  $tags
     * @param  ?array<\Kount\Models\Components\PolicyManagementTagWeight>  $tagWeights
     * @param  ?\Kount\Models\Components\V2Set  $set
     * @param  ?\Kount\Models\Components\V2Segment  $segment
     * @param  ?array<\Kount\Models\Components\EvaluateEventAction>  $actions
     * @phpstan-pure
     */
    public function __construct(?PaymentsDecisionPaymentsDecision $decision = null, ?PolicyManagementSetExecuted $setExecuted = null, ?PolicyManagementSegmentExecuted $segmentExecuted = null, ?array $policiesExecuted = null, ?array $tags = null, ?array $tagWeights = null, ?V2Set $set = null, ?V2Segment $segment = null, ?array $actions = null)
    {
        $this->decision = $decision;
        $this->setExecuted = $setExecuted;
        $this->segmentExecuted = $segmentExecuted;
        $this->policiesExecuted = $policiesExecuted;
        $this->tags = $tags;
        $this->tagWeights = $tagWeights;
        $this->set = $set;
        $this->segment = $segment;
        $this->actions = $actions;
    }
}
