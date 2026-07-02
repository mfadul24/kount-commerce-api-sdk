<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class GetOrderResponseReversals
{
    /**
     *
     * @var ?\Kount\Models\Components\GetOrderResponseChargeback $chargeback
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('chargeback')]
    public ?GetOrderResponseChargeback $chargeback = null;

    /**
     *
     * @var ?\Kount\Models\Components\GetOrderResponseRefund $refund
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('refund')]
    public ?GetOrderResponseRefund $refund = null;

    /**
     *
     * @var ?\Kount\Models\Components\FraudReportType $fraudReportType
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fraudReportType')]
    public ?FraudReportType $fraudReportType = null;

    /**
     * @param  ?\Kount\Models\Components\GetOrderResponseChargeback  $chargeback
     * @param  ?\Kount\Models\Components\GetOrderResponseRefund  $refund
     * @param  ?\Kount\Models\Components\FraudReportType  $fraudReportType
     * @phpstan-pure
     */
    public function __construct(?GetOrderResponseChargeback $chargeback = null, ?GetOrderResponseRefund $refund = null, ?FraudReportType $fraudReportType = null)
    {
        $this->chargeback = $chargeback;
        $this->refund = $refund;
        $this->fraudReportType = $fraudReportType;
    }
}
