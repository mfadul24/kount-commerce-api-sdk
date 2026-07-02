<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum VerificationVerification: string
{
    case Match = 'MATCH';
    case NoMatch = 'NO_MATCH';
    case Unknown = 'UNKNOWN';
}
