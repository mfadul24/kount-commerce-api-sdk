<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class V2SegmentExecuted
{
    /**
     *
     * @var ?\Kount\Models\Components\V2Segment $segment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('segment')]
    public ?V2Segment $segment = null;

    /**
     * $policiesExecuted
     *
     * @var ?array<\Kount\Models\Components\CommerceorchestratorV2PolicyExecuted> $policiesExecuted
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('policiesExecuted')]
    public ?array $policiesExecuted = null;

    /**
     * $tags
     *
     * @var ?array<string> $tags
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('tags')]
    public ?array $tags = null;

    /**
     * @param  ?\Kount\Models\Components\V2Segment  $segment
     * @param  ?array<\Kount\Models\Components\CommerceorchestratorV2PolicyExecuted>  $policiesExecuted
     * @param  ?array<string>  $tags
     * @phpstan-pure
     */
    public function __construct(?V2Segment $segment = null, ?array $policiesExecuted = null, ?array $tags = null)
    {
        $this->segment = $segment;
        $this->policiesExecuted = $policiesExecuted;
        $this->tags = $tags;
    }
}
