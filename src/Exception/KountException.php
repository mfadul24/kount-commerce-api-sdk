<?php

declare(strict_types=1);

namespace Kount\Exception;

/**
 * Marker interface implemented by every exception this SDK throws,
 * so consumers can `catch (KountException $e)` for all failure modes.
 */
interface KountException extends \Throwable
{
}
