<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ReversalsUpdateError
{
    /**
     *
     * @var ?string $orderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('orderId')]
    public ?string $orderId = null;

    /**
     *
     * @var ?string $error
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('error')]
    public ?string $error = null;

    /**
     * @param  ?string  $orderId
     * @param  ?string  $error
     * @phpstan-pure
     */
    public function __construct(?string $orderId = null, ?string $error = null)
    {
        $this->orderId = $orderId;
        $this->error = $error;
    }
}
