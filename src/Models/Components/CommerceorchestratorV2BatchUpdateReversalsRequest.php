<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2BatchUpdateReversalsRequest
{
    /**
     * @param ?array<ReversalsUpdate> $reversalsUpdates
     * @phpstan-pure
     */
    public function __construct(
        /**
         * $reversalsUpdates
         */
        #[SerializedName('reversalsUpdates')]
        public ?array $reversalsUpdates = null
    ) {
    }
}
