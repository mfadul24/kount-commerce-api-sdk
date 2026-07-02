<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyTransaction
{
    /**
     *
     * @var ?string $transactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactionId')]
    public ?string $transactionId = null;

    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Payment $payment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('payment')]
    public ?K360commonV1Payment $payment = null;

    /**
     *
     * @var ?\Kount\Models\Components\OrderPatchBodyAuthorizationStatus $authorizationStatus
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('authorizationStatus')]
    public ?OrderPatchBodyAuthorizationStatus $authorizationStatus = null;

    /**
     *
     * @var ?string $processorMerchantId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processorMerchantId')]
    public ?string $processorMerchantId = null;

    /**
     * $reversals
     *
     * @var ?array<\Kount\Models\Components\OrderPatchBodyReversals> $reversals
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('reversals')]
    public ?array $reversals = null;

    /**
     *
     * @var ?string $acquisitionDate
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('acquisitionDate')]
    public ?string $acquisitionDate = null;

    /**
     * @param  ?string  $transactionId
     * @param  ?\Kount\Models\Components\K360commonV1Payment  $payment
     * @param  ?\Kount\Models\Components\OrderPatchBodyAuthorizationStatus  $authorizationStatus
     * @param  ?string  $processorMerchantId
     * @param  ?array<\Kount\Models\Components\OrderPatchBodyReversals>  $reversals
     * @param  ?string  $acquisitionDate
     * @phpstan-pure
     */
    public function __construct(?string $transactionId = null, ?K360commonV1Payment $payment = null, ?OrderPatchBodyAuthorizationStatus $authorizationStatus = null, ?string $processorMerchantId = null, ?array $reversals = null, ?string $acquisitionDate = null)
    {
        $this->transactionId = $transactionId;
        $this->payment = $payment;
        $this->authorizationStatus = $authorizationStatus;
        $this->processorMerchantId = $processorMerchantId;
        $this->reversals = $reversals;
        $this->acquisitionDate = $acquisitionDate;
    }
}
