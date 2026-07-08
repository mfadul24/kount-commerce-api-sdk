<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ErrorResponseErrorObject
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * Response code
         */
        #[SerializedName('code')]
        public ?int $code = null,
        /**
         * Response message
         */
        #[SerializedName('message')]
        public ?string $message = null
    ) {
    }
}
