<?php

declare(strict_types=1);

namespace Kount\Models\Components;

enum FraudReportType: string
{
    case None = 'NONE';
    case Tc40 = 'TC40';
    case Safe = 'SAFE';
    case Other = 'OTHER';
}
