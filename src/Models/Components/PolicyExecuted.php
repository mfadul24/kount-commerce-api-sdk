<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PolicyExecuted
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The unique ID of the policy.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * The name of the policy.
         */
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('outcome')]
        public ?Outcome $outcome = null
    ) {
    }
}
