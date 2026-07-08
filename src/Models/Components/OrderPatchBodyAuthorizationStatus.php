<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OrderPatchBodyAuthorizationStatus
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('authResult')]
        public ?AuthorizationAuthorization $authResult = null,
        #[SerializedName('verificationResponse')]
        public ?VerificationResponse $verificationResponse = null,
        #[SerializedName('gateway')]
        public ?OrderPatchBodyGateway $gateway = null,
        #[SerializedName('processorAuthCode')]
        public ?string $processorAuthCode = null,
        #[SerializedName('acquirerReferenceNumber')]
        public ?string $acquirerReferenceNumber = null
    ) {
    }
}
