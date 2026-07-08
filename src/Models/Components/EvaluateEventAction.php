<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EvaluateEventAction
{
    /**
     * @param  ?array<string>  $values
     * @param ?array<AddToListActionValue> $addToListValues
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('type')]
        public ?EvaluateEventActionType $type = null,
        /**
         * $values
         */
        #[SerializedName('values')]
        public ?array $values = null,
        #[SerializedName('error')]
        public ?string $error = null,
        /**
         * $addToListValues
         */
        #[SerializedName('addToListValues')]
        public ?array $addToListValues = null
    ) {
    }
}
