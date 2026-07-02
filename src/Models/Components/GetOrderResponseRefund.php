<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class GetOrderResponseRefund
{
    /**
     *
     * @var ?bool $isRefund
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isRefund')]
    public ?bool $isRefund = null;

    /**
     *
     * @var ?string $refundDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('refundDateTime')]
    public ?string $refundDateTime = null;

    /**
     *
     * @var ?int $refundAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('refundAmount')]
    public ?int $refundAmount = null;

    /**
     *
     * @var ?string $currency
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('currency')]
    public ?string $currency = null;

    /**
     * @param  ?bool  $isRefund
     * @param  ?string  $refundDateTime
     * @param  ?int  $refundAmount
     * @param  ?string  $currency
     * @phpstan-pure
     */
    public function __construct(?bool $isRefund = null, ?string $refundDateTime = null, ?int $refundAmount = null, ?string $currency = null)
    {
        $this->isRefund = $isRefund;
        $this->refundDateTime = $refundDateTime;
        $this->refundAmount = $refundAmount;
        $this->currency = $currency;
    }
}
