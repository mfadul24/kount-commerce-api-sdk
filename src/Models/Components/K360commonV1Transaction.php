<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class K360commonV1Transaction
{
    /**
     * @param ?array<ItemQuantity> $items
     * @param ?array<Reversal> $reversals
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The name of the payment processor that processed the transaction. E.g.: "PayPal"
         */
        #[SerializedName('processor')]
        public ?string $processor = null,
        /**
         * A unique identification number attached to a business that tells the payment processing systems involved in a transaction where to send which funds. Uniqueness for this property is not enforced. The format is processor specific, but is typically a 16-digit number.
         */
        #[SerializedName('processorMerchantId')]
        public ?string $processorMerchantId = null,
        #[SerializedName('payment')]
        public ?K360commonV1Payment $payment = null,
        /**
         * The total amount of the order without shipping and tax included in its lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('subtotal')]
        public ?string $subtotal = null,
        /**
         * The total amount of currency in the transaction in its lowest denomination. For example, the lowest denomination in USD is the penny, so $1.00 has a "total" of "100". The total must be a natural number, which includes "0".
         */
        #[SerializedName('orderTotal')]
        public ?string $orderTotal = null,
        /**
         * The three-letter ISO-4217 code of the currency used in the transaction. If a code is not provided, it defaults to "USD"
         */
        #[SerializedName('currency')]
        public ?string $currency = null,
        #[SerializedName('tax')]
        public ?Tax $tax = null,
        #[SerializedName('billedPerson')]
        public ?Person $billedPerson = null,
        /**
         * A string containing one of an enumeration of statuses the payment may be in as it is processed. Statuses: "PENDING", "AUTHORIZED", "REFUSED", "CAPTURED", "ERROR", "EXPIRED", "CANCELED", "SENT_FOR_REFUND", "REFUNDED", "REFUND_FAILED", "SETTLED", "INFORMATION_REQUESTED", "INFORMATION_SUPPLIED", "CHARGED_BACK", "CHARGEBACK_REVERSED", "DISPUTE_EXPIRED", "DISPUTE_RESERVE_RELEASED", "DISPUTED_FUNDS_HELD", "DISPUTED_FUNDS_RELEASED"
         */
        #[SerializedName('transactionStatus')]
        public ?string $transactionStatus = null,
        #[SerializedName('authorizationStatus')]
        public ?AuthorizationStatus $authorizationStatus = null,
        /**
         * The merchant-provided unique identifier for this transaction. Uniqueness for this property is not enforced.
         */
        #[SerializedName('merchantTransactionId')]
        public ?string $merchantTransactionId = null,
        /**
         * Indicates which of the items described in the items array were paid for in this transaction, indicated by an item ID and a quantity.
         */
        #[SerializedName('items')]
        public ?array $items = null,
        /**
         * $reversals
         */
        #[SerializedName('reversals')]
        public ?array $reversals = null,
        #[SerializedName('acquisitionDate')]
        public ?string $acquisitionDate = null
    ) {
    }
}
