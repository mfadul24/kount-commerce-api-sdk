<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class K360commonV1Name
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The first name of the person.
         */
        #[SerializedName('first')]
        public ?string $first = null,
        /**
         * The name the person would like to be addressed by.
         */
        #[SerializedName('preferred')]
        public ?string $preferred = null,
        /**
         * The family name of the person.
         */
        #[SerializedName('family')]
        public ?string $family = null,
        /**
         * The middle name of the person.
         */
        #[SerializedName('middle')]
        public ?string $middle = null,
        /**
         * The prefix of the name of the person.
         */
        #[SerializedName('prefix')]
        public ?string $prefix = null,
        /**
         * The suffix of the name of the person.
         */
        #[SerializedName('suffix')]
        public ?string $suffix = null
    ) {
    }
}
