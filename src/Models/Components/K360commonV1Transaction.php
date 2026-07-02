<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class K360commonV1Transaction
{
    /**
     * The name of the payment processor that processed the transaction. E.g.: "PayPal"
     *
     * @var ?string $processor
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processor')]
    public ?string $processor = null;

    /**
     * A unique identification number attached to a business that tells the payment processing systems involved in a transaction where to send which funds. Uniqueness for this property is not enforced. The format is processor specific, but is typically a 16-digit number.
     *
     * @var ?string $processorMerchantId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processorMerchantId')]
    public ?string $processorMerchantId = null;

    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Payment $payment
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('payment')]
    public ?K360commonV1Payment $payment = null;

    /**
     * The total amount of the order without shipping and tax included in its lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
     *
     * @var ?string $subtotal
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('subtotal')]
    public ?string $subtotal = null;

    /**
     * The total amount of currency in the transaction in its lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
     *
     * @var ?string $orderTotal
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('orderTotal')]
    public ?string $orderTotal = null;

    /**
     * The three-letter ISO-4217 code of the currency used in the transaction. If a code is not provided, it defaults to "USD"
     *
     * @var ?string $currency
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('currency')]
    public ?string $currency = null;

    /**
     *
     * @var ?\Kount\Models\Components\Tax $tax
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('tax')]
    public ?Tax $tax = null;

    /**
     *
     * @var ?\Kount\Models\Components\Person $billedPerson
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('billedPerson')]
    public ?Person $billedPerson = null;

    /**
     * A string containing one of an enumeration of statuses the payment may be in as it is processed. Statuses: "PENDING", "AUTHORIZED", "REFUSED", "CAPTURED", "ERROR", "EXPIRED", "CANCELED", "SENT_FOR_REFUND", "REFUNDED", "REFUND_FAILED", "SETTLED", "INFORMATION_REQUESTED", "INFORMATION_SUPPLIED", "CHARGED_BACK", "CHARGEBACK_REVERSED", "DISPUTE_EXPIRED", "DISPUTE_RESERVE_RELEASED", "DISPUTED_FUNDS_HELD", "DISPUTED_FUNDS_RELEASED"
     *
     * @var ?string $transactionStatus
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('transactionStatus')]
    public ?string $transactionStatus = null;

    /**
     *
     * @var ?\Kount\Models\Components\AuthorizationStatus $authorizationStatus
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('authorizationStatus')]
    public ?AuthorizationStatus $authorizationStatus = null;

    /**
     * The merchant-provided unique identifier for this transaction. Uniqueness for this property is not enforced.
     *
     * @var ?string $merchantTransactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('merchantTransactionId')]
    public ?string $merchantTransactionId = null;

    /**
     * Indicates which of the items described in the items array were paid for in this transaction, indicated by an item ID and a quantity.
     *
     * @var ?array<\Kount\Models\Components\ItemQuantity> $items
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('items')]
    public ?array $items = null;

    /**
     * $reversals
     *
     * @var ?array<\Kount\Models\Components\Reversal> $reversals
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
     * @param  ?string  $processor
     * @param  ?string  $processorMerchantId
     * @param  ?\Kount\Models\Components\K360commonV1Payment  $payment
     * @param  ?string  $subtotal
     * @param  ?string  $orderTotal
     * @param  ?string  $currency
     * @param  ?\Kount\Models\Components\Tax  $tax
     * @param  ?\Kount\Models\Components\Person  $billedPerson
     * @param  ?string  $transactionStatus
     * @param  ?\Kount\Models\Components\AuthorizationStatus  $authorizationStatus
     * @param  ?string  $merchantTransactionId
     * @param  ?array<\Kount\Models\Components\ItemQuantity>  $items
     * @param  ?array<\Kount\Models\Components\Reversal>  $reversals
     * @param  ?string  $acquisitionDate
     * @phpstan-pure
     */
    public function __construct(?string $processor = null, ?string $processorMerchantId = null, ?K360commonV1Payment $payment = null, ?string $subtotal = null, ?string $orderTotal = null, ?string $currency = null, ?Tax $tax = null, ?Person $billedPerson = null, ?string $transactionStatus = null, ?AuthorizationStatus $authorizationStatus = null, ?string $merchantTransactionId = null, ?array $items = null, ?array $reversals = null, ?string $acquisitionDate = null)
    {
        $this->processor = $processor;
        $this->processorMerchantId = $processorMerchantId;
        $this->payment = $payment;
        $this->subtotal = $subtotal;
        $this->orderTotal = $orderTotal;
        $this->currency = $currency;
        $this->tax = $tax;
        $this->billedPerson = $billedPerson;
        $this->transactionStatus = $transactionStatus;
        $this->authorizationStatus = $authorizationStatus;
        $this->merchantTransactionId = $merchantTransactionId;
        $this->items = $items;
        $this->reversals = $reversals;
        $this->acquisitionDate = $acquisitionDate;
    }
}
