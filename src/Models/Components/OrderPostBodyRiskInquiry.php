<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPostBodyRiskInquiry
{
    /**
     *
     * @var ?\Kount\Models\Components\OrderPostBodyDevice $device
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('device')]
    public ?OrderPostBodyDevice $device = null;

    /**
     * @param  ?\Kount\Models\Components\OrderPostBodyDevice  $device
     * @phpstan-pure
     */
    public function __construct(?OrderPostBodyDevice $device = null)
    {
        $this->device = $device;
    }
}
