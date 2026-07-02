<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class PolicyManagementTagWeight
{
    /**
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     *
     * @var ?int $value
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('value')]
    public ?int $value = null;

    /**
     *
     * @var ?int $weight
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('weight')]
    public ?int $weight = null;

    /**
     * @param  ?string  $name
     * @param  ?int  $value
     * @param  ?int  $weight
     * @phpstan-pure
     */
    public function __construct(?string $name = null, ?int $value = null, ?int $weight = null)
    {
        $this->name = $name;
        $this->value = $value;
        $this->weight = $weight;
    }
}
