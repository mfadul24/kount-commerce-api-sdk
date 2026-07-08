<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AgentAlt
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('id')]
        public ?string $id = null,
        #[SerializedName('username')]
        public ?string $username = null,
        #[SerializedName('displayName')]
        public ?string $displayName = null
    ) {
    }
}
