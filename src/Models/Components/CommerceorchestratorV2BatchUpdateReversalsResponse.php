<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2BatchUpdateReversalsResponse
{
    /**
     * $errors
     *
     * @var ?array<\Kount\Models\Components\ReversalsUpdateError> $errors
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('errors')]
    public ?array $errors = null;

    /**
     * @param  ?array<\Kount\Models\Components\ReversalsUpdateError>  $errors
     * @phpstan-pure
     */
    public function __construct(?array $errors = null)
    {
        $this->errors = $errors;
    }
}
