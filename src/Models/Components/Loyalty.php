<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Loyalty
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The unique identifier for the loyalty transaction. Uniqueness for this property is not enforced.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * A description of the loyalty program being applied.
         */
        #[SerializedName('description')]
        public ?string $description = null,
        #[SerializedName('credit')]
        public ?Credit $credit = null
    ) {
    }
}
