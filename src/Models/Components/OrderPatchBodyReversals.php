<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyReversals
{
    /**
     *
     * @var ?string $voidedAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('voidedAmount')]
    public ?string $voidedAmount = null;

    /**
     *
     * @var ?string $voidedDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('voidedDateTime')]
    public ?string $voidedDateTime = null;

    /**
     *
     * @var ?string $refundAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('refundAmount')]
    public ?string $refundAmount = null;

    /**
     *
     * @var ?\Kount\Models\Components\OrderPatchBodyRma $rma
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('rma')]
    public ?OrderPatchBodyRma $rma = null;

    /**
     * @param  ?string  $voidedAmount
     * @param  ?string  $voidedDateTime
     * @param  ?string  $refundAmount
     * @param  ?\Kount\Models\Components\OrderPatchBodyRma  $rma
     * @phpstan-pure
     */
    public function __construct(?string $voidedAmount = null, ?string $voidedDateTime = null, ?string $refundAmount = null, ?OrderPatchBodyRma $rma = null)
    {
        $this->voidedAmount = $voidedAmount;
        $this->voidedDateTime = $voidedDateTime;
        $this->refundAmount = $refundAmount;
        $this->rma = $rma;
    }
}
