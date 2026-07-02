<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class V2InsightsResponse
{
    /**
     *
     * @var ?bool $isVerifiedDomain
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isVerifiedDomain')]
    public ?bool $isVerifiedDomain = null;

    /**
     *
     * @var ?string $firstSeen
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('firstSeen')]
    public ?string $firstSeen = null;

    /**
     *
     * @var ?string $mostRecent
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('mostRecent')]
    public ?string $mostRecent = null;

    /**
     * @param  ?bool  $isVerifiedDomain
     * @param  ?string  $firstSeen
     * @param  ?string  $mostRecent
     * @phpstan-pure
     */
    public function __construct(?bool $isVerifiedDomain = null, ?string $firstSeen = null, ?string $mostRecent = null)
    {
        $this->isVerifiedDomain = $isVerifiedDomain;
        $this->firstSeen = $firstSeen;
        $this->mostRecent = $mostRecent;
    }
}
