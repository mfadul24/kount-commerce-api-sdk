<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Person
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('name')]
        public ?K360commonV1Name $name = null,
        /**
         * The phone number of the person the order is being shipped to in the E.123 standard format.
         *
         * Fulfillment Classes: All
         */
        #[SerializedName('phoneNumber')]
        public ?string $phoneNumber = null,
        /**
         * The email address of the person the order is shipped to.
         *
         * Fulfillment Classes: All
         */
        #[SerializedName('emailAddress')]
        public ?string $emailAddress = null,
        #[SerializedName('address')]
        public ?K360commonV1Address $address = null,
        #[SerializedName('dateOfBirth')]
        public ?string $dateOfBirth = null
    ) {
    }
}
