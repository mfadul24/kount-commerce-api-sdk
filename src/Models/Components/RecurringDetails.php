<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class RecurringDetails
{
    /**
     *
     * @var ?string $startDate
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('startDate')]
    public ?string $startDate = null;

    /**
     *
     * @var ?string $endDate
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('endDate')]
    public ?string $endDate = null;

    /**
     *
     * @var ?string $initialBillingAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('initialBillingAmount')]
    public ?string $initialBillingAmount = null;

    /**
     *
     * @var ?string $periodBillingAmount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('periodBillingAmount')]
    public ?string $periodBillingAmount = null;

    /**
     *
     * @var ?string $period
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('period')]
    public ?string $period = null;

    /**
     *
     * @var ?string $externalSubscriptionId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('externalSubscriptionId')]
    public ?string $externalSubscriptionId = null;

    /**
     *
     * @var ?string $status
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('status')]
    public ?string $status = null;

    /**
     *
     * @var ?string $nextBillingDate
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('nextBillingDate')]
    public ?string $nextBillingDate = null;

    /**
     *
     * @var ?\Kount\Models\Components\RecurringDetailsNextBillingProduct $nextBillingProduct
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('nextBillingProduct')]
    public ?RecurringDetailsNextBillingProduct $nextBillingProduct = null;

    /**
     *
     * @var ?int $billingCycle
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('billingCycle')]
    public ?int $billingCycle = null;

    /**
     *
     * @var ?string $description
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('description')]
    public ?string $description = null;

    /**
     * @param  ?string  $startDate
     * @param  ?string  $endDate
     * @param  ?string  $initialBillingAmount
     * @param  ?string  $periodBillingAmount
     * @param  ?string  $period
     * @param  ?string  $externalSubscriptionId
     * @param  ?string  $status
     * @param  ?string  $nextBillingDate
     * @param  ?\Kount\Models\Components\RecurringDetailsNextBillingProduct  $nextBillingProduct
     * @param  ?int  $billingCycle
     * @param  ?string  $description
     * @phpstan-pure
     */
    public function __construct(?string $startDate = null, ?string $endDate = null, ?string $initialBillingAmount = null, ?string $periodBillingAmount = null, ?string $period = null, ?string $externalSubscriptionId = null, ?string $status = null, ?string $nextBillingDate = null, ?RecurringDetailsNextBillingProduct $nextBillingProduct = null, ?int $billingCycle = null, ?string $description = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->initialBillingAmount = $initialBillingAmount;
        $this->periodBillingAmount = $periodBillingAmount;
        $this->period = $period;
        $this->externalSubscriptionId = $externalSubscriptionId;
        $this->status = $status;
        $this->nextBillingDate = $nextBillingDate;
        $this->nextBillingProduct = $nextBillingProduct;
        $this->billingCycle = $billingCycle;
        $this->description = $description;
    }
}
