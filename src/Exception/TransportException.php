<?php

declare(strict_types=1);

namespace Kount\Exception;

/**
 * The PSR-18 client failed to deliver the request (network error, timeout,
 * DNS failure, ...). The original ClientExceptionInterface is available via
 * getPrevious().
 */
class TransportException extends \RuntimeException implements KountException
{
}
