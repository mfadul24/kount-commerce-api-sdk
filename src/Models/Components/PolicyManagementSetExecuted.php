<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class PolicyManagementSetExecuted
{
    /**
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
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
