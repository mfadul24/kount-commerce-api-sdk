<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2UpdateOrderResponse
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('orderId')]
        public ?string $orderId = null,
        #[SerializedName('merchantOrderId')]
        public ?string $merchantOrderId = null,
        #[SerializedName('channel')]
        public ?string $channel = null,
        #[SerializedName('deviceSessionId')]
        public ?string $deviceSessionId = null,
        #[SerializedName('creationDateTime')]
        public ?string $creationDateTime = null
    ) {
    }
}
