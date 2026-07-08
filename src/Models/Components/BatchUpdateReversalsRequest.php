<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class BatchUpdateReversalsRequest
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

    /**
     * Start an empty batch request, then chain `addReversalsUpdate()` per
     * reversal to update.
     */
    public static function create(): self
    {
        return new self();
    }

    public function addReversalsUpdate(ReversalsUpdate $reversalsUpdate): self
    {
        $updates = $this->reversalsUpdates ?? [];
        $updates[] = $reversalsUpdate;
        $this->reversalsUpdates = $updates;

        return $this;
    }
}
