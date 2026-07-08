<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPostBodyDevice
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('id')]
        public ?string $id = null
    ) {
    }
}
