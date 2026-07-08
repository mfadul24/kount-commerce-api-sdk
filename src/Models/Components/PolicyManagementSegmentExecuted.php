<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PolicyManagementSegmentExecuted
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('id')]
        public ?string $id = null,
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('priority')]
        public ?int $priority = null
    ) {
    }
}
