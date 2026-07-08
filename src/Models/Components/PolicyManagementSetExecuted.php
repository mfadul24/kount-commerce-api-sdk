<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PolicyManagementSetExecuted
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('version')]
        public ?string $version = null
    ) {
    }
}
