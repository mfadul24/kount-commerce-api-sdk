<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class VerificationResponse
{
    /**
     *
     * @var ?\Kount\Models\Components\VerificationVerification $cvvStatus
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('cvvStatus')]
    public ?VerificationVerification $cvvStatus = null;

    /**
     *
     * @var ?\Kount\Models\Components\AvsAvs $avsStatus
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('avsStatus')]
    public ?AvsAvs $avsStatus = null;

    /**
     * @param  ?\Kount\Models\Components\VerificationVerification  $cvvStatus
     * @param  ?\Kount\Models\Components\AvsAvs  $avsStatus
     * @phpstan-pure
     */
    public function __construct(?VerificationVerification $cvvStatus = null, ?AvsAvs $avsStatus = null)
    {
        $this->cvvStatus = $cvvStatus;
        $this->avsStatus = $avsStatus;
    }
}
