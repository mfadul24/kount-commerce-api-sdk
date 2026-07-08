<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class VerificationResponse
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('cvvStatus')]
        public ?VerificationVerification $cvvStatus = null,
        #[SerializedName('avsStatus')]
        public ?AvsAvs $avsStatus = null
    ) {
    }
}
