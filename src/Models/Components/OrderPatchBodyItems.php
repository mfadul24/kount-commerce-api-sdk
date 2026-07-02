<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyItems
{
    /**
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     *
     * @var ?\Kount\Models\Components\RecurringDetails $recurring
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('recurring')]
    public ?RecurringDetails $recurring = null;

    /**
     * @param  ?string  $id
     * @param  ?\Kount\Models\Components\RecurringDetails  $recurring
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?RecurringDetails $recurring = null)
    {
        $this->id = $id;
        $this->recurring = $recurring;
    }
}
