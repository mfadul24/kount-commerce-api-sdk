<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AdvertisingEvent
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('type')]
        public ?string $type = null,
        #[SerializedName('value')]
        public ?string $value = null
    ) {
    }
}
