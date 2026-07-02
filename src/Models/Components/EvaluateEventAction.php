<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class EvaluateEventAction
{
    /**
     *
     * @var ?\Kount\Models\Components\EvaluateEventActionType $type
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('type')]
    public ?EvaluateEventActionType $type = null;

    /**
     * $values
     *
     * @var ?array<string> $values
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('values')]
    public ?array $values = null;

    /**
     *
     * @var ?string $error
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('error')]
    public ?string $error = null;

    /**
     * $addToListValues
     *
     * @var ?array<\Kount\Models\Components\AddToListActionValue> $addToListValues
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('addToListValues')]
    public ?array $addToListValues = null;

    /**
     * @param  ?\Kount\Models\Components\EvaluateEventActionType  $type
     * @param  ?array<string>  $values
     * @param  ?string  $error
     * @param  ?array<\Kount\Models\Components\AddToListActionValue>  $addToListValues
     * @phpstan-pure
     */
    public function __construct(?EvaluateEventActionType $type = null, ?array $values = null, ?string $error = null, ?array $addToListValues = null)
    {
        $this->type = $type;
        $this->values = $values;
        $this->error = $error;
        $this->addToListValues = $addToListValues;
    }
}
