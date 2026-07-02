<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ReversalsUpdateChargeback
{
    /**
     *
     * @var ?bool $isChargeback
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isChargeback')]
    public ?bool $isChargeback = null;

    /**
     *
     * @var ?string $transactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactionId')]
    public ?string $transactionId = null;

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
     * @param  ?string  $transactionId
     * @param  ?string  $reasonCode
     * @param  ?string  $cardType
     * @phpstan-pure
     */
    public function __construct(?bool $isChargeback = null, ?string $transactionId = null, ?string $reasonCode = null, ?string $cardType = null)
    {
        $this->isChargeback = $isChargeback;
        $this->transactionId = $transactionId;
        $this->reasonCode = $reasonCode;
        $this->cardType = $cardType;
    }
}
