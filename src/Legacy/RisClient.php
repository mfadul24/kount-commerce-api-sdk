<?php

declare(strict_types=1);

namespace Kount\Legacy;

use Kount\KountCommerceApi;

/**
 * Drop-in style entry point for legacy RIS consumers: translates an Inquiry
 * into a Payments Fraud 2.0 order evaluation. All 2.0 exceptions
 * (Kount\Exception\KountException) pass through unchanged.
 */
final class RisClient
{
    public function __construct(private readonly KountCommerceApi $sdk)
    {
    }

    public function process(Inquiry $inquiry): Response
    {
        $result = $this->sdk->orders->evaluate($inquiry->toOrderPostBody(), riskInquiry: true);

        return new Response($result);
    }
}
