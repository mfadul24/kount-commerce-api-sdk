<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class AddToListActionValue
{
    /**
     * $listIds
     *
     * @var ?array<string> $listIds
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('listIds')]
    public ?array $listIds = null;

    /**
     * $fieldTypes
     *
     * @var ?array<\Kount\Models\Components\ListFieldType> $fieldTypes
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fieldTypes')]
    public ?array $fieldTypes = null;

    /**
     * @param  ?array<string>  $listIds
     * @param  ?array<\Kount\Models\Components\ListFieldType>  $fieldTypes
     * @phpstan-pure
     */
    public function __construct(?array $listIds = null, ?array $fieldTypes = null)
    {
        $this->listIds = $listIds;
        $this->fieldTypes = $fieldTypes;
    }
}
