<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Promotion
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The merchant-provided identifier for the promotion. Uniqueness for this property is not enforced.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * The merchant-provided promotion description.
         */
        #[SerializedName('description')]
        public ?string $description = null,
        /**
         * The merchant-provided promotion status.
         */
        #[SerializedName('status')]
        public ?string $status = null,
        /**
         * The merchant-provided promotion status reason.
         */
        #[SerializedName('statusReason')]
        public ?string $statusReason = null,
        #[SerializedName('discount')]
        public ?Discount $discount = null,
        #[SerializedName('credit')]
        public ?Credit $credit = null
    ) {
    }
}
