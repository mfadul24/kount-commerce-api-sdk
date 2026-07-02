<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ReversalsUpdateRefund
{
    /**
     *
     * @var ?bool $isRefund
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isRefund')]
    public ?bool $isRefund = null;

    /**
     *
     * @var ?string $transactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactionId')]
    public ?string $transactionId = null;

    /**
     *
     * @var ?string $dateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('dateTime')]
    public ?string $dateTime = null;

    /**
     *
     * @var ?int $amount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('amount')]
    public ?int $amount = null;

    /**
     *
     * @var ?string $currency
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('currency')]
    public ?string $currency = null;

    /**
     *
     * @var ?string $gatewayReceipt
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('gatewayReceipt')]
    public ?string $gatewayReceipt = null;

    /**
     * @param  ?bool  $isRefund
     * @param  ?string  $transactionId
     * @param  ?string  $dateTime
     * @param  ?int  $amount
     * @param  ?string  $currency
     * @param  ?string  $gatewayReceipt
     * @phpstan-pure
     */
    public function __construct(?bool $isRefund = null, ?string $transactionId = null, ?string $dateTime = null, ?int $amount = null, ?string $currency = null, ?string $gatewayReceipt = null)
    {
        $this->isRefund = $isRefund;
        $this->transactionId = $transactionId;
        $this->dateTime = $dateTime;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->gatewayReceipt = $gatewayReceipt;
    }
}
