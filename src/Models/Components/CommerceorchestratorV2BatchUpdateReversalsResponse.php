<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2BatchUpdateReversalsResponse
{
    /**
     * @param ?array<ReversalsUpdateError> $errors
     * @phpstan-pure
     */
    public function __construct(
        /**
         * $errors
         */
        #[SerializedName('errors')]
        public ?array $errors = null
    ) {
    }
}
