<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBodyRma
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('reason')]
        public ?string $reason = null,
        #[SerializedName('number')]
        public ?string $number = null
    ) {
    }
}
