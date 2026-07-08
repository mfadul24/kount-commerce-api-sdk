<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2GetOrderResponse
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('version')]
        public ?string $version = null,
        #[SerializedName('order')]
        public ?GetOrderResponseOrder $order = null
    ) {
    }
}
