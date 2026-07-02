<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class V2Segment
{
    /**
     * The unique ID of the segment that was executed during order evaluation.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * The name of the segment that was executed during order evaluation.
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     *
     * @var ?int $priority
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('priority')]
    public ?int $priority = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $name
     * @param  ?int  $priority
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $name = null, ?int $priority = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->priority = $priority;
    }
}
