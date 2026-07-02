<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class OrderPatchBodyAuthorizationStatus
{
    /**
     *
     * @var ?\Kount\Models\Components\AuthorizationAuthorization $authResult
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('authResult')]
    public ?AuthorizationAuthorization $authResult = null;

    /**
     *
     * @var ?\Kount\Models\Components\VerificationResponse $verificationResponse
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('verificationResponse')]
    public ?VerificationResponse $verificationResponse = null;

    /**
     *
     * @var ?\Kount\Models\Components\OrderPatchBodyGateway $gateway
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('gateway')]
    public ?OrderPatchBodyGateway $gateway = null;

    /**
     *
     * @var ?string $processorAuthCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('processorAuthCode')]
    public ?string $processorAuthCode = null;

    /**
     *
     * @var ?string $acquirerReferenceNumber
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('acquirerReferenceNumber')]
    public ?string $acquirerReferenceNumber = null;

    /**
     * @param  ?\Kount\Models\Components\AuthorizationAuthorization  $authResult
     * @param  ?\Kount\Models\Components\VerificationResponse  $verificationResponse
     * @param  ?\Kount\Models\Components\OrderPatchBodyGateway  $gateway
     * @param  ?string  $processorAuthCode
     * @param  ?string  $acquirerReferenceNumber
     * @phpstan-pure
     */
    public function __construct(?AuthorizationAuthorization $authResult = null, ?VerificationResponse $verificationResponse = null, ?OrderPatchBodyGateway $gateway = null, ?string $processorAuthCode = null, ?string $acquirerReferenceNumber = null)
    {
        $this->authResult = $authResult;
        $this->verificationResponse = $verificationResponse;
        $this->gateway = $gateway;
        $this->processorAuthCode = $processorAuthCode;
        $this->acquirerReferenceNumber = $acquirerReferenceNumber;
    }
}
