<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class AgentAlt
{
    /**
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     *
     * @var ?string $username
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('username')]
    public ?string $username = null;

    /**
     *
     * @var ?string $displayName
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('displayName')]
    public ?string $displayName = null;

    /**
     * @param  ?string  $name
     * @param  ?string  $id
     * @param  ?string  $username
     * @param  ?string  $displayName
     * @phpstan-pure
     */
    public function __construct(?string $name = null, ?string $id = null, ?string $username = null, ?string $displayName = null)
    {
        $this->name = $name;
        $this->id = $id;
        $this->username = $username;
        $this->displayName = $displayName;
    }
}
