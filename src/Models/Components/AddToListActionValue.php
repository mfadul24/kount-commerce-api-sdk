<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AddToListActionValue
{
    /**
     * @param  ?array<string>  $listIds
     * @param ?array<ListFieldType> $fieldTypes
     * @phpstan-pure
     */
    public function __construct(
        /**
         * $listIds
         */
        #[SerializedName('listIds')]
        public ?array $listIds = null,
        /**
         * $fieldTypes
         */
        #[SerializedName('fieldTypes')]
        public ?array $fieldTypes = null
    ) {
    }
}
