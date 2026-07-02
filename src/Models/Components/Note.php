<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Note
{
    /**
     *
     * @var ?\Kount\Models\Components\AgentAlt $agentActor
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('agentActor')]
    public ?AgentAlt $agentActor = null;

    /**
     *
     * @var ?string $note
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('note')]
    public ?string $note = null;

    /**
     *
     * @var ?string $timestamp
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('timestamp')]
    public ?string $timestamp = null;

    /**
     *
     * @var ?bool $isAutomated
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isAutomated')]
    public ?bool $isAutomated = null;

    /**
     * @param  ?\Kount\Models\Components\AgentAlt  $agentActor
     * @param  ?string  $note
     * @param  ?string  $timestamp
     * @param  ?bool  $isAutomated
     * @phpstan-pure
     */
    public function __construct(?AgentAlt $agentActor = null, ?string $note = null, ?string $timestamp = null, ?bool $isAutomated = null)
    {
        $this->agentActor = $agentActor;
        $this->note = $note;
        $this->timestamp = $timestamp;
        $this->isAutomated = $isAutomated;
    }
}
