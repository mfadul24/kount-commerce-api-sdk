<?php

declare(strict_types=1);

namespace Kount\Models\Errors;

use Kount\Models\Components\ErrorResponseErrorObject;
use Symfony\Component\Serializer\Attribute\SerializedName;

/**
 * Error document returned by the Kount API on 4xx/5xx responses. Exposed on
 * Kount\Exception\ApiException::$errorDetails when the body was parseable.
 */
class K360commonV1ErrorResponse
{
    public function __construct(
        /**
         * Unique event identifier throughout Kount systems
         */
        #[SerializedName('correlationId')]
        public ?string $correlationId = null,
        #[SerializedName('error')]
        public ?ErrorResponseErrorObject $error = null
    ) {
    }
}
