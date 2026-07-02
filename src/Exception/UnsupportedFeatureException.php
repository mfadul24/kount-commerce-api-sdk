<?php

declare(strict_types=1);

namespace Kount\Exception;

/**
 * A legacy RIS feature that has no equivalent in the Kount 360 / Payments
 * Fraud 2.0 API (e.g. Khash payment encoding). Thrown instead of silently
 * ignoring the call; see docs/ for the migration guide.
 */
class UnsupportedFeatureException extends \RuntimeException implements KountException
{
}
