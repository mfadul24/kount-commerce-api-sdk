<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2PolicyExecuted
{
    /**
     * The unique ID of the policy.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * The name of the policy.
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     *
     * @var ?\Kount\Models\Components\CommerceorchestratorV2Outcome $outcome
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('outcome')]
    public ?CommerceorchestratorV2Outcome $outcome = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $name
     * @param  ?\Kount\Models\Components\CommerceorchestratorV2Outcome  $outcome
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $name = null, ?CommerceorchestratorV2Outcome $outcome = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->outcome = $outcome;
    }
}
