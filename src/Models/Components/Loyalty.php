<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Loyalty
{
    /**
     * The unique identifier for the loyalty transaction. Uniqueness for this property is not enforced.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * A description of the loyalty program being applied.
     *
     * @var ?string $description
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('description')]
    public ?string $description = null;

    /**
     *
     * @var ?\Kount\Models\Components\Credit $credit
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('credit')]
    public ?Credit $credit = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $description
     * @param  ?\Kount\Models\Components\Credit  $credit
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $description = null, ?Credit $credit = null)
    {
        $this->id = $id;
        $this->description = $description;
        $this->credit = $credit;
    }
}
