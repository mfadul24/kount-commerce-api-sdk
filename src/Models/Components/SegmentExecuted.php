<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class SegmentExecuted
{
    /**
     * @param ?array<PolicyExecuted> $policiesExecuted
     * @param  ?array<string>  $tags
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('segment')]
        public ?Segment $segment = null,
        /**
         * $policiesExecuted
         */
        #[SerializedName('policiesExecuted')]
        public ?array $policiesExecuted = null,
        /**
         * $tags
         */
        #[SerializedName('tags')]
        public ?array $tags = null
    ) {
    }
}
