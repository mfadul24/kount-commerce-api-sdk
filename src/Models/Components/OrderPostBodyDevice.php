<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPostBodyDevice
{
    /**
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * @param  ?string  $id
     * @phpstan-pure
     */
    public function __construct(?string $id = null)
    {
        $this->id = $id;
    }
}
