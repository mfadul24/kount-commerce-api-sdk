<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum AuthorizationAuthorization: string
{
    case Approved = 'APPROVED';
    case Declined = 'DECLINED';
    case Error = 'ERROR';
    case Unknown = 'UNKNOWN';
}
