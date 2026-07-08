<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Merchant
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('name')]
        public ?string $name = null,
        #[SerializedName('storeName')]
        public ?string $storeName = null,
        #[SerializedName('websiteUrl')]
        public ?string $websiteUrl = null,
        #[SerializedName('id')]
        public ?string $id = null,
        #[SerializedName('contactEmail')]
        public ?string $contactEmail = null,
        #[SerializedName('contactPhoneNumber')]
        public ?string $contactPhoneNumber = null
    ) {
    }
}
