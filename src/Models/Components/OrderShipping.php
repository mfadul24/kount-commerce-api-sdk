<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderShipping
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('provider')]
        public ?string $provider = null,
        #[SerializedName('trackingNumber')]
        public ?string $trackingNumber = null,
        #[SerializedName('method')]
        public ?string $method = null,
        #[SerializedName('shippedDateTime')]
        public ?string $shippedDateTime = null,
        #[SerializedName('deliveredDateTime')]
        public ?string $deliveredDateTime = null
    ) {
    }
}
