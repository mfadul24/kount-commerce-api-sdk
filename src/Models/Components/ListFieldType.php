<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ListFieldType
{
    /**
     *
     * @var ?\Kount\Models\Components\ListFieldTypePF $paymentFraud
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('paymentFraud')]
    public ?ListFieldTypePF $paymentFraud = null;

    /**
     *
     * @var ?\Kount\Models\Components\ListFieldTypeAP $accountProtection
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('accountProtection')]
    public ?ListFieldTypeAP $accountProtection = null;

    /**
     *
     * @var ?\Kount\Models\Components\ListFieldTypeIDP $identityProofing
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('identityProofing')]
    public ?ListFieldTypeIDP $identityProofing = null;

    /**
     *
     * @var ?\Kount\Models\Components\ListFieldTypeAPP $appRisk
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('appRisk')]
    public ?ListFieldTypeAPP $appRisk = null;

    /**
     * @param  ?\Kount\Models\Components\ListFieldTypePF  $paymentFraud
     * @param  ?\Kount\Models\Components\ListFieldTypeAP  $accountProtection
     * @param  ?\Kount\Models\Components\ListFieldTypeIDP  $identityProofing
     * @param  ?\Kount\Models\Components\ListFieldTypeAPP  $appRisk
     * @phpstan-pure
     */
    public function __construct(?ListFieldTypePF $paymentFraud = null, ?ListFieldTypeAP $accountProtection = null, ?ListFieldTypeIDP $identityProofing = null, ?ListFieldTypeAPP $appRisk = null)
    {
        $this->paymentFraud = $paymentFraud;
        $this->accountProtection = $accountProtection;
        $this->identityProofing = $identityProofing;
        $this->appRisk = $appRisk;
    }
}
