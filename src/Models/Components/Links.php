<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Links
{
    /**
     *
     * @var ?string $viewOrderUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('viewOrderUrl')]
    public ?string $viewOrderUrl = null;

    /**
     *
     * @var ?string $requestRefundUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('requestRefundUrl')]
    public ?string $requestRefundUrl = null;

    /**
     *
     * @var ?string $buyAgainUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('buyAgainUrl')]
    public ?string $buyAgainUrl = null;

    /**
     *
     * @var ?string $writeReviewUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('writeReviewUrl')]
    public ?string $writeReviewUrl = null;

    /**
     * @param  ?string  $viewOrderUrl
     * @param  ?string  $requestRefundUrl
     * @param  ?string  $buyAgainUrl
     * @param  ?string  $writeReviewUrl
     * @phpstan-pure
     */
    public function __construct(?string $viewOrderUrl = null, ?string $requestRefundUrl = null, ?string $buyAgainUrl = null, ?string $writeReviewUrl = null)
    {
        $this->viewOrderUrl = $viewOrderUrl;
        $this->requestRefundUrl = $requestRefundUrl;
        $this->buyAgainUrl = $buyAgainUrl;
        $this->writeReviewUrl = $writeReviewUrl;
    }
}
