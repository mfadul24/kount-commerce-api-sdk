<?php

declare(strict_types=1);

namespace Kount\Exception;

/**
 * The API answered with a success status but the body could not be decoded
 * into the expected model (wrong content type, invalid JSON, missing
 * required fields).
 */
class MalformedResponseException extends \RuntimeException implements KountException
{
}
