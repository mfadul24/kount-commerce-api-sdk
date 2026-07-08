<?php

declare(strict_types=1);

namespace Kount\Legacy;

use Kount\Models\Components\EvaluateOrderRiskResponse;
use Kount\Models\Components\PaymentsDecisionPaymentsDecision;

/**
 * Legacy-RIS style accessors over a Payments Fraud 2.0 evaluation response.
 */
final readonly class Response
{
    public function __construct(private EvaluateOrderRiskResponse $raw)
    {
    }

    /**
     * Omniscore (0-99 float) of the risk inquiry.
     */
    public function getOmniscore(): ?float
    {
        return $this->raw->order?->riskInquiry?->omniscore;
    }

    /**
     * Legacy alias: Payments Fraud 2.0 collapses the old RIS score and
     * Omniscore into one score, so this returns the same value as
     * getOmniscore().
     */
    public function getScore(): ?float
    {
        return $this->getOmniscore();
    }

    /**
     * Decision as the legacy single letter: A (approve), D (decline),
     * R (review). Null when the response carried no decision or a decision
     * unknown to the legacy vocabulary (see getDecisionRaw() for the
     * unmapped value).
     */
    public function getDecision(): ?string
    {
        return match ($this->raw->order?->riskInquiry?->decision) {
            PaymentsDecisionPaymentsDecision::Approve => 'A',
            PaymentsDecisionPaymentsDecision::Decline => 'D',
            PaymentsDecisionPaymentsDecision::Review => 'R',
            default => null,
        };
    }

    /**
     * The unmapped Payments Fraud 2.0 decision value (e.g. "APPROVE").
     */
    public function getDecisionRaw(): ?string
    {
        return $this->raw->order?->riskInquiry?->decision?->value;
    }

    /**
     * Maps riskInquiry.reasonCode — in 2.0 these are merchant-defined
     * history codes, not the legacy decision rationale. For "why was this
     * decision reached" inspect getRaw()->order->riskInquiry->policyManagement.
     */
    public function getReason(): ?string
    {
        return $this->raw->order?->riskInquiry?->reasonCode;
    }

    /**
     * Full typed 2.0 response for anything the legacy accessors don't cover.
     */
    public function getRaw(): EvaluateOrderRiskResponse
    {
        return $this->raw;
    }
}
