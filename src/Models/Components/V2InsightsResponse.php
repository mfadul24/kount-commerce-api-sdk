<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class V2InsightsResponse
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('isVerifiedDomain')]
        public ?bool $isVerifiedDomain = null,
        #[SerializedName('firstSeen')]
        public ?string $firstSeen = null,
        #[SerializedName('mostRecent')]
        public ?string $mostRecent = null
    ) {
    }
}
