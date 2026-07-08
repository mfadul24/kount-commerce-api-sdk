<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RecurringDetails
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('startDate')]
        public ?string $startDate = null,
        #[SerializedName('endDate')]
        public ?string $endDate = null,
        #[SerializedName('initialBillingAmount')]
        public ?string $initialBillingAmount = null,
        #[SerializedName('periodBillingAmount')]
        public ?string $periodBillingAmount = null,
        #[SerializedName('period')]
        public ?string $period = null,
        #[SerializedName('externalSubscriptionId')]
        public ?string $externalSubscriptionId = null,
        #[SerializedName('status')]
        public ?string $status = null,
        #[SerializedName('nextBillingDate')]
        public ?string $nextBillingDate = null,
        #[SerializedName('nextBillingProduct')]
        public ?RecurringDetailsNextBillingProduct $nextBillingProduct = null,
        #[SerializedName('billingCycle')]
        public ?int $billingCycle = null,
        #[SerializedName('description')]
        public ?string $description = null
    ) {
    }
}
