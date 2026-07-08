<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Note
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('agentActor')]
        public ?AgentAlt $agentActor = null,
        #[SerializedName('note')]
        public ?string $note = null,
        #[SerializedName('timestamp')]
        public ?string $timestamp = null,
        #[SerializedName('isAutomated')]
        public ?bool $isAutomated = null
    ) {
    }
}
