<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RiskInquiry
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('decision')]
        public ?PaymentsDecisionPaymentsDecision $decision = null,
        /**
         * A number between 0 and 100 indicating the machine-learning model's evaluation of the transaction risk. The higher the score, the safer the transaction was evaluated to be.
         */
        #[SerializedName('omniscore')]
        public ?float $omniscore = null,
        #[SerializedName('persona')]
        public ?V2Persona $persona = null,
        #[SerializedName('device')]
        public ?CommerceorchestratorV2Device $device = null,
        #[SerializedName('segmentExecuted')]
        public ?V2SegmentExecuted $segmentExecuted = null,
        #[SerializedName('email')]
        public ?V2InsightsResponse $email = null,
        #[SerializedName('policyManagement')]
        public ?PolicyManagement $policyManagement = null,
        /**
         * Customer defined codes to explain transaction history.
         */
        #[SerializedName('reasonCode')]
        public ?string $reasonCode = null
    ) {
    }
}
