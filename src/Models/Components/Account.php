<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Account
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The merchant-provided unique account ID of the user that placed the order. Uniqueness for this property is not enforced.
         */
        #[SerializedName('id')]
        public ?string $id = null,
        /**
         * Merchant-provided categorization of the account.
         */
        #[SerializedName('type')]
        public ?string $type = null,
        /**
         * The date and time that the user's account was created in the ISO 8601 format.
         */
        #[SerializedName('creationDateTime')]
        public ?\DateTime $creationDateTime = null,
        /**
         * The username of the user's account.
         */
        #[SerializedName('username')]
        public ?string $username = null,
        /**
         * A boolean indicating whether the user's account is still active.
         */
        #[SerializedName('accountIsActive')]
        public ?bool $accountIsActive = null
    ) {
    }
}
