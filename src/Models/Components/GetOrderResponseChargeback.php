<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class GetOrderResponseChargeback
{
    /**
     *
     * @var ?bool $isChargeback
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isChargeback')]
    public ?bool $isChargeback = null;

    /**
     *
     * @var ?string $reasonCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reasonCode')]
    public ?string $reasonCode = null;

    /**
     *
     * @var ?string $cardType
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('cardType')]
    public ?string $cardType = null;

    /**
     * @param  ?bool  $isChargeback
     * @param  ?string  $reasonCode
     * @param  ?string  $cardType
     * @phpstan-pure
     */
    public function __construct(?bool $isChargeback = null, ?string $reasonCode = null, ?string $cardType = null)
    {
        $this->isChargeback = $isChargeback;
        $this->reasonCode = $reasonCode;
        $this->cardType = $cardType;
    }
}
