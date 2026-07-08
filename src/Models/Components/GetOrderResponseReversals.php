<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetOrderResponseReversals
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('chargeback')]
        public ?GetOrderResponseChargeback $chargeback = null,
        #[SerializedName('refund')]
        public ?GetOrderResponseRefund $refund = null,
        #[SerializedName('fraudReportType')]
        public ?FraudReportType $fraudReportType = null
    ) {
    }
}
