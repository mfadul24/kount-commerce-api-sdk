<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AuthorizationStatus
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('authResult')]
        public ?AuthorizationAuthorization $authResult = null,
        /**
         * The date/time when the transaction was performed. Supported date/time format is RFC 3339. For example, "2021-03-02T19:01:37Z".
         */
        #[SerializedName('dateTime')]
        public ?\DateTime $dateTime = null,
        #[SerializedName('verificationResponse')]
        public ?VerificationResponse $verificationResponse = null,
        /**
         * The code returned by the payment provider for the reason a card was declined.
         */
        #[SerializedName('declineCode')]
        public ?string $declineCode = null,
        /**
         * The payment processor-provided authorization code.
         */
        #[SerializedName('processorAuthCode')]
        public ?string $processorAuthCode = null,
        /**
         * The unique ID the payment processor or gateway uses for the order. This field isn't required, but it is highly recommended. Uniqueness for this property is not enforced.
         */
        #[SerializedName('processorTransactionId')]
        public ?string $processorTransactionId = null,
        /**
         * A unique identifier for a credit or debit card transaction, assigned by the acquiring bank as the transaction is routed through the card network. Used to identify the transaction during error investigation and dispute resolution. The format is a 23-digit numeric string.
         */
        #[SerializedName('acquirerReferenceNumber')]
        public ?string $acquirerReferenceNumber = null,
        #[SerializedName('gateway')]
        public ?AuthorizationStatusGateway $gateway = null,
        #[SerializedName('eciResponseCode')]
        public ?string $eciResponseCode = null
    ) {
    }
}
