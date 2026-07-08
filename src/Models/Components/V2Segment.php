<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class V2Segment
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The unique ID of the segment that was executed during order evaluation.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * The name of the segment that was executed during order evaluation.
         */
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('priority')]
        public ?int $priority = null
    ) {
    }
}
