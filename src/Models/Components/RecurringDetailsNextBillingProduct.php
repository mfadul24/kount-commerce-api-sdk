<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class RecurringDetailsNextBillingProduct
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
     * @param  ?string  $name
     * @param  ?string  $id
     * @phpstan-pure
     */
    public function __construct(?string $name = null, ?string $id = null)
    {
        $this->name = $name;
        $this->id = $id;
    }
}
