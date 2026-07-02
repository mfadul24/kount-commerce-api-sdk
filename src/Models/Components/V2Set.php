<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class V2Set
{
    /**
     * The name of the policy set that was executed to perform the risk inquiry on this order.
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     * The version of the policy set that was executed to perform the risk inquiry on this order in the format of the ISO 8601 date/time when the version was created.
     *
     * @var ?string $version
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('version')]
    public ?string $version = null;

    /**
     * @param  ?string  $name
     * @param  ?string  $version
     * @phpstan-pure
     */
    public function __construct(?string $name = null, ?string $version = null)
    {
        $this->name = $name;
        $this->version = $version;
    }
}
