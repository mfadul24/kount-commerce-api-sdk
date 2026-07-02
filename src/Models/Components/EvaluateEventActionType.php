<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum EvaluateEventActionType: string
{
    case AssignAgent = 'ASSIGN_AGENT';
    case AssignQueue = 'ASSIGN_QUEUE';
    case AssignFraudAssessment = 'ASSIGN_FRAUD_ASSESSMENT';
    case RemoveAgent = 'REMOVE_AGENT';
    case RemoveTags = 'REMOVE_TAGS';
    case CallEkata = 'CALL_EKATA';
    case AddToList = 'ADD_TO_LIST';
    case AddTags = 'ADD_TAGS';
}
