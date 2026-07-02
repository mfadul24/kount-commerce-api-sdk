<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class AdvertisingEvent
{
    /**
     *
     * @var ?string $type
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('type')]
    public ?string $type = null;

    /**
     *
     * @var ?string $value
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('value')]
    public ?string $value = null;

    /**
     * @param  ?string  $type
     * @param  ?string  $value
     * @phpstan-pure
     */
    public function __construct(?string $type = null, ?string $value = null)
    {
        $this->type = $type;
        $this->value = $value;
    }
}
