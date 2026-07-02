<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum PaymentsDecisionPaymentsDecision: string
{
    case Approve = 'APPROVE';
    case Decline = 'DECLINE';
    case Review = 'REVIEW';
}
