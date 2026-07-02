<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderTransaction
{
    /**
     *
     * @var ?string $transactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactionId')]
    public ?string $transactionId = null;

    /**
     *
     * @var ?string $merchantTransactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantTransactionId')]
    public ?string $merchantTransactionId = null;

    /**
     * An object containing the properties of the specific type of payment that was used for this transaction.
     *
     * @var ?array<\Kount\Models\Components\OrderPayment> $payment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('payment')]
    public ?array $payment = null;

    /**
     *
     * @var ?string $processorMerchantId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processorMerchantId')]
    public ?string $processorMerchantId = null;

    /**
     * @param  ?string  $transactionId
     * @param  ?string  $merchantTransactionId
     * @param  ?array<\Kount\Models\Components\OrderPayment>  $payment
     * @param  ?string  $processorMerchantId
     * @phpstan-pure
     */
    public function __construct(?string $transactionId = null, ?string $merchantTransactionId = null, ?array $payment = null, ?string $processorMerchantId = null)
    {
        $this->transactionId = $transactionId;
        $this->merchantTransactionId = $merchantTransactionId;
        $this->payment = $payment;
        $this->processorMerchantId = $processorMerchantId;
    }
}
