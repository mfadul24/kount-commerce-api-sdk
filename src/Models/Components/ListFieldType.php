<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ListFieldType
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('paymentFraud')]
        public ?ListFieldTypePF $paymentFraud = null,
        #[SerializedName('accountProtection')]
        public ?ListFieldTypeAP $accountProtection = null,
        #[SerializedName('identityProofing')]
        public ?ListFieldTypeIDP $identityProofing = null,
        #[SerializedName('appRisk')]
        public ?ListFieldTypeAPP $appRisk = null
    ) {
    }
}
