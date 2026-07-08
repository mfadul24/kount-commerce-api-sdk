<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReversalsUpdateError
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('orderId')]
        public ?string $orderId = null,
        #[SerializedName('error')]
        public ?string $error = null
    ) {
    }
}
