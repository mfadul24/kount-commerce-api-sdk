<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PolicyManagement
{
    /**
     * @param ?array<PolicyExecuted> $policiesExecuted
     * @param  ?array<string>  $tags
     * @param ?array<PolicyManagementTagWeight> $tagWeights
     * @param ?array<EvaluateEventAction> $actions
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('decision')]
        public ?PaymentsDecisionPaymentsDecision $decision = null,
        #[SerializedName('setExecuted')]
        public ?PolicyManagementSetExecuted $setExecuted = null,
        #[SerializedName('segmentExecuted')]
        public ?PolicyManagementSegmentExecuted $segmentExecuted = null,
        /**
         * $policiesExecuted
         */
        #[SerializedName('policiesExecuted')]
        public ?array $policiesExecuted = null,
        /**
         * $tags
         */
        #[SerializedName('tags')]
        public ?array $tags = null,
        /**
         * $tagWeights
         */
        #[SerializedName('tagWeights')]
        public ?array $tagWeights = null,
        #[SerializedName('set')]
        public ?Set $set = null,
        #[SerializedName('segment')]
        public ?Segment $segment = null,
        /**
         * $actions
         */
        #[SerializedName('actions')]
        public ?array $actions = null
    ) {
    }
}
