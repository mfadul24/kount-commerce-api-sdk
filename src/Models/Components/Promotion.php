<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Promotion
{
    /**
     * The merchant-provided identifier for the promotion. Uniqueness for this property is not enforced.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * The merchant-provided promotion description.
     *
     * @var ?string $description
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('description')]
    public ?string $description = null;

    /**
     * The merchant-provided promotion status.
     *
     * @var ?string $status
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('status')]
    public ?string $status = null;

    /**
     * The merchant-provided promotion status reason.
     *
     * @var ?string $statusReason
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('statusReason')]
    public ?string $statusReason = null;

    /**
     *
     * @var ?\Kount\Models\Components\Discount $discount
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('discount')]
    public ?Discount $discount = null;

    /**
     *
     * @var ?\Kount\Models\Components\Credit $credit
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('credit')]
    public ?Credit $credit = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $description
     * @param  ?string  $status
     * @param  ?string  $statusReason
     * @param  ?\Kount\Models\Components\Discount  $discount
     * @param  ?\Kount\Models\Components\Credit  $credit
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $description = null, ?string $status = null, ?string $statusReason = null, ?Discount $discount = null, ?Credit $credit = null)
    {
        $this->id = $id;
        $this->description = $description;
        $this->status = $status;
        $this->statusReason = $statusReason;
        $this->discount = $discount;
        $this->credit = $credit;
    }
}
