<?php

declare(strict_types=1);

namespace Kount\Exception;

use Kount\Models\Components\RpcStatus;
use Kount\Models\Errors\K360commonV1ErrorResponse;
use Psr\Http\Message\ResponseInterface;

/**
 * The API answered with a non-2xx status. Carries the HTTP status, the raw
 * body, and the typed error details when the body was parseable: POST 400/500
 * bodies arrive as $errorDetails (K360 error document), all other error
 * bodies as $rpcStatus (google.rpc.Status). At most one of the two is set.
 */
class ApiException extends \RuntimeException implements KountException
{
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly string $body,
        public readonly ?ResponseInterface $response = null,
        public readonly ?K360commonV1ErrorResponse $errorDetails = null,
        public readonly ?RpcStatus $rpcStatus = null,
    ) {
        parent::__construct($message);
    }
}
