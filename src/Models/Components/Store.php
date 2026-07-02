<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Store
{
    /**
     * A string containing the merchant-provided unique identifier for the store. Uniqueness for this property is not enforced.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * A string containing the human-readable name of the store.
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Address $address
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('address')]
    public ?K360commonV1Address $address = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $name
     * @param  ?\Kount\Models\Components\K360commonV1Address  $address
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $name = null, ?K360commonV1Address $address = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->address = $address;
    }
}
