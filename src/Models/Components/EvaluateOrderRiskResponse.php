<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class EvaluateOrderRiskResponse
{
    /**
     * The version of the Payment Risk endpoint response contract used for this response, as a string containing a three-digit semantic version number.
     *
     * @var ?string $version
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('version')]
    public ?string $version = null;

    /**
     *
     * @var ?\Kount\Models\Components\CommerceorchestratorV2Order $order
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('order')]
    public ?CommerceorchestratorV2Order $order = null;

    /**
     * $warnings
     *
     * @var ?array<string> $warnings
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('warnings')]
    public ?array $warnings = null;

    /**
     * @param  ?string  $version
     * @param  ?\Kount\Models\Components\CommerceorchestratorV2Order  $order
     * @param  ?array<string>  $warnings
     * @phpstan-pure
     */
    public function __construct(?string $version = null, ?CommerceorchestratorV2Order $order = null, ?array $warnings = null)
    {
        $this->version = $version;
        $this->order = $order;
        $this->warnings = $warnings;
    }
}
