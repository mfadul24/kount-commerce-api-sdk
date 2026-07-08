<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PolicyManagementTagWeight
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('value')]
        public ?int $value = null,
        #[SerializedName('weight')]
        public ?int $weight = null
    ) {
    }
}
