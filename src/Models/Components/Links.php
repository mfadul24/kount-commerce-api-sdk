<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Links
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('viewOrderUrl')]
        public ?string $viewOrderUrl = null,
        #[SerializedName('requestRefundUrl')]
        public ?string $requestRefundUrl = null,
        #[SerializedName('buyAgainUrl')]
        public ?string $buyAgainUrl = null,
        #[SerializedName('writeReviewUrl')]
        public ?string $writeReviewUrl = null
    ) {
    }
}
