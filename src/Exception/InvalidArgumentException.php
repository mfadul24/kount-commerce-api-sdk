<?php

declare(strict_types=1);

namespace Kount\Exception;

/**
 * Pre-send validation failure (empty order id, missing credentials, negative
 * total). Never reaches the network. Extends the native class so existing
 * `catch (\InvalidArgumentException)` blocks keep working.
 */
class InvalidArgumentException extends \InvalidArgumentException implements KountException
{
}
