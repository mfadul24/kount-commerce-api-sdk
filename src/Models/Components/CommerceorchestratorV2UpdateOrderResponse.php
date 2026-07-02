<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2UpdateOrderResponse
{
    /**
     *
     * @var ?string $orderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('orderId')]
    public ?string $orderId = null;

    /**
     *
     * @var ?string $merchantOrderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantOrderId')]
    public ?string $merchantOrderId = null;

    /**
     *
     * @var ?string $channel
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('channel')]
    public ?string $channel = null;

    /**
     *
     * @var ?string $deviceSessionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('deviceSessionId')]
    public ?string $deviceSessionId = null;

    /**
     *
     * @var ?string $creationDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('creationDateTime')]
    public ?string $creationDateTime = null;

    /**
     * @param  ?string  $orderId
     * @param  ?string  $merchantOrderId
     * @param  ?string  $channel
     * @param  ?string  $deviceSessionId
     * @param  ?string  $creationDateTime
     * @phpstan-pure
     */
    public function __construct(?string $orderId = null, ?string $merchantOrderId = null, ?string $channel = null, ?string $deviceSessionId = null, ?string $creationDateTime = null)
    {
        $this->orderId = $orderId;
        $this->merchantOrderId = $merchantOrderId;
        $this->channel = $channel;
        $this->deviceSessionId = $deviceSessionId;
        $this->creationDateTime = $creationDateTime;
    }
}
