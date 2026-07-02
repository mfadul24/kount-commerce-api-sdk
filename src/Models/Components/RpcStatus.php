<?php

declare(strict_types=1);

namespace Kount\Models\Components;

/**
 * google.rpc.Status — the error body of GET/PATCH/batch operations and of
 * every POST status other than 400/500. Exposed on
 * Kount\Exception\ApiException::$rpcStatus.
 */
class RpcStatus
{
    /**
     * @param ?array<int, array<string, mixed>> $details raw protobuf-Any
     *  detail objects as decoded JSON; each carries its type under the
     *  '@type' key
     */
    public function __construct(
        public readonly ?int $code = null,
        public readonly ?string $message = null,
        public readonly ?array $details = null,
    ) {
    }
}
