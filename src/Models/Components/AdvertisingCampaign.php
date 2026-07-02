<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class AdvertisingCampaign
{
    /**
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $name
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $name = null)
    {
        $this->id = $id;
        $this->name = $name;
    }
}
