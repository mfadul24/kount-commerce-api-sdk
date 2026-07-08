<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReversalsUpdate
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('orderId')]
        public ?string $orderId = null,
        #[SerializedName('chargeback')]
        public ?ReversalsUpdateChargeback $chargeback = null,
        #[SerializedName('refund')]
        public ?ReversalsUpdateRefund $refund = null,
        #[SerializedName('fraudReportType')]
        public ?FraudReportType $fraudReportType = null
    ) {
    }
}
