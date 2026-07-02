<?php

declare(strict_types=1);

namespace Kount\Models\Errors;

use Kount\Models\Components;

/**
 * Error document returned by the Kount API on 4xx/5xx responses. Exposed on
 * Kount\Exception\ApiException::$errorDetails when the body was parseable.
 */
class K360commonV1ErrorResponse
{
    /**
     * Unique event identifier throughout Kount systems
     *
     * @var ?string $correlationId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('correlationId')]
    public ?string $correlationId = null;

    /**
     *
     * @var ?\Kount\Models\Components\ErrorResponseErrorObject $error
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('error')]
    public ?Components\ErrorResponseErrorObject $error = null;

    /**
     * @param  ?string  $correlationId
     * @param  ?\Kount\Models\Components\ErrorResponseErrorObject  $error
     */
    public function __construct(?string $correlationId = null, ?Components\ErrorResponseErrorObject $error = null)
    {
        $this->correlationId = $correlationId;
        $this->error = $error;
    }
}
