<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EvaluateOrderRiskResponse
{
    /**
     * @param  ?array<string>  $warnings
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The version of the Payment Risk endpoint response contract used for this response, as a string containing a three-digit semantic version number.
         */
        #[SerializedName('version')]
        public ?string $version = null,
        #[SerializedName('order')]
        public ?CommerceorchestratorV2Order $order = null,
        /**
         * $warnings
         */
        #[SerializedName('warnings')]
        public ?array $warnings = null
    ) {
    }
}
