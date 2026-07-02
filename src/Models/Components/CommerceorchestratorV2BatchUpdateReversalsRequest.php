<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2BatchUpdateReversalsRequest
{
    /**
     * $reversalsUpdates
     *
     * @var ?array<\Kount\Models\Components\ReversalsUpdate> $reversalsUpdates
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reversalsUpdates')]
    public ?array $reversalsUpdates = null;

    /**
     * @param  ?array<\Kount\Models\Components\ReversalsUpdate>  $reversalsUpdates
     * @phpstan-pure
     */
    public function __construct(?array $reversalsUpdates = null)
    {
        $this->reversalsUpdates = $reversalsUpdates;
    }
}
