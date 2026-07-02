<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyRma
{
    /**
     *
     * @var ?string $reason
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reason')]
    public ?string $reason = null;

    /**
     *
     * @var ?string $number
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('number')]
    public ?string $number = null;

    /**
     * @param  ?string  $reason
     * @param  ?string  $number
     * @phpstan-pure
     */
    public function __construct(?string $reason = null, ?string $number = null)
    {
        $this->reason = $reason;
        $this->number = $number;
    }
}
