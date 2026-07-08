<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2Outcome
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The type of the outcome.
         */
        #[SerializedName('type')]
        public ?string $type = null,
        /**
         * the value of the outcome.
         */
        #[SerializedName('value')]
        public ?string $value = null
    ) {
    }
}
