<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class AuthorizationStatus
{
    /**
     *
     * @var ?\Kount\Models\Components\AuthorizationAuthorization $authResult
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('authResult')]
    public ?AuthorizationAuthorization $authResult = null;

    /**
     * The date/time when the transaction was performed. Supported date/time format is RFC 3339. For example, "2021-03-02T19:01:37Z".
     *
     * @var ?\DateTime $dateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('dateTime')]
    public ?\DateTime $dateTime = null;

    /**
     *
     * @var ?\Kount\Models\Components\VerificationResponse $verificationResponse
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('verificationResponse')]
    public ?VerificationResponse $verificationResponse = null;

    /**
     * The code returned by the payment provider for the reason a card was declined.
     *
     * @var ?string $declineCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('declineCode')]
    public ?string $declineCode = null;

    /**
     * The payment processor-provided authorization code.
     *
     * @var ?string $processorAuthCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processorAuthCode')]
    public ?string $processorAuthCode = null;

    /**
     * The unique ID the payment processor or gateway uses for the order. This field isn't required, but it is highly recommended. Uniqueness for this property is not enforced.
     *
     * @var ?string $processorTransactionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processorTransactionId')]
    public ?string $processorTransactionId = null;

    /**
     * A unique identifier for a credit or debit card transaction, assigned by the acquiring bank as the transaction is routed through the card network. Used to identify the transaction during error investigation and dispute resolution. The format is a 23-digit numeric string.
     *
     * @var ?string $acquirerReferenceNumber
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('acquirerReferenceNumber')]
    public ?string $acquirerReferenceNumber = null;

    /**
     *
     * @var ?\Kount\Models\Components\AuthorizationStatusGateway $gateway
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('gateway')]
    public ?AuthorizationStatusGateway $gateway = null;

    /**
     *
     * @var ?string $eciResponseCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('eciResponseCode')]
    public ?string $eciResponseCode = null;

    /**
     * @param  ?\Kount\Models\Components\AuthorizationAuthorization  $authResult
     * @param  ?\DateTime  $dateTime
     * @param  ?\Kount\Models\Components\VerificationResponse  $verificationResponse
     * @param  ?string  $declineCode
     * @param  ?string  $processorAuthCode
     * @param  ?string  $processorTransactionId
     * @param  ?string  $acquirerReferenceNumber
     * @param  ?\Kount\Models\Components\AuthorizationStatusGateway  $gateway
     * @param  ?string  $eciResponseCode
     * @phpstan-pure
     */
    public function __construct(?AuthorizationAuthorization $authResult = null, ?\DateTime $dateTime = null, ?VerificationResponse $verificationResponse = null, ?string $declineCode = null, ?string $processorAuthCode = null, ?string $processorTransactionId = null, ?string $acquirerReferenceNumber = null, ?AuthorizationStatusGateway $gateway = null, ?string $eciResponseCode = null)
    {
        $this->authResult = $authResult;
        $this->dateTime = $dateTime;
        $this->verificationResponse = $verificationResponse;
        $this->declineCode = $declineCode;
        $this->processorAuthCode = $processorAuthCode;
        $this->processorTransactionId = $processorTransactionId;
        $this->acquirerReferenceNumber = $acquirerReferenceNumber;
        $this->gateway = $gateway;
        $this->eciResponseCode = $eciResponseCode;
    }
}
