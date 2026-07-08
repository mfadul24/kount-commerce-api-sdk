<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class V2Set
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The name of the policy set that was executed to perform the risk inquiry on this order.
         */
        #[SerializedName('name')]
        public ?string $name = null,
        /**
         * The version of the policy set that was executed to perform the risk inquiry on this order in the format of the ISO 8601 date/time when the version was created.
         */
        #[SerializedName('version')]
        public ?string $version = null
    ) {
    }
}
