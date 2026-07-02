<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2GetOrderResponse
{
    /**
     *
     * @var ?string $version
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('version')]
    public ?string $version = null;

    /**
     *
     * @var ?\Kount\Models\Components\GetOrderResponseOrder $order
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('order')]
    public ?GetOrderResponseOrder $order = null;

    /**
     * @param  ?string  $version
     * @param  ?\Kount\Models\Components\GetOrderResponseOrder  $order
     * @phpstan-pure
     */
    public function __construct(?string $version = null, ?GetOrderResponseOrder $order = null)
    {
        $this->version = $version;
        $this->order = $order;
    }
}
