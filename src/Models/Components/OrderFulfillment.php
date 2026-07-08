<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderFulfillment
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('fulfillmentId')]
        public ?string $fulfillmentId = null,
        #[SerializedName('merchantFulfillmentId')]
        public ?string $merchantFulfillmentId = null,
        #[SerializedName('shipping')]
        public ?OrderShipping $shipping = null,
        #[SerializedName('status')]
        public ?string $status = null,
        #[SerializedName('accessUrl')]
        public ?string $accessUrl = null,
        #[SerializedName('digitalDownloaded')]
        public ?bool $digitalDownloaded = null,
        #[SerializedName('downnloadDeviceIp')]
        public ?string $downnloadDeviceIp = null
    ) {
    }
}
