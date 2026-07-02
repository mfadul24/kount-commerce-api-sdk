<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ReversalsUpdate
{
    /**
     *
     * @var ?string $orderId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('orderId')]
    public ?string $orderId = null;

    /**
     *
     * @var ?\Kount\Models\Components\ReversalsUpdateChargeback $chargeback
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('chargeback')]
    public ?ReversalsUpdateChargeback $chargeback = null;

    /**
     *
     * @var ?\Kount\Models\Components\ReversalsUpdateRefund $refund
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('refund')]
    public ?ReversalsUpdateRefund $refund = null;

    /**
     *
     * @var ?\Kount\Models\Components\FraudReportType $fraudReportType
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('fraudReportType')]
    public ?FraudReportType $fraudReportType = null;

    /**
     * @param  ?string  $orderId
     * @param  ?\Kount\Models\Components\ReversalsUpdateChargeback  $chargeback
     * @param  ?\Kount\Models\Components\ReversalsUpdateRefund  $refund
     * @param  ?\Kount\Models\Components\FraudReportType  $fraudReportType
     * @phpstan-pure
     */
    public function __construct(?string $orderId = null, ?ReversalsUpdateChargeback $chargeback = null, ?ReversalsUpdateRefund $refund = null, ?FraudReportType $fraudReportType = null)
    {
        $this->orderId = $orderId;
        $this->chargeback = $chargeback;
        $this->refund = $refund;
        $this->fraudReportType = $fraudReportType;
    }
}
