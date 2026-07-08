<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Advertising
{
    /**
     * @param ?array<AdvertisingEvent> $events
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('channel')]
        public ?string $channel = null,
        #[SerializedName('campaign')]
        public ?AdvertisingCampaign $campaign = null,
        #[SerializedName('affiliate')]
        public ?string $affiliate = null,
        #[SerializedName('subAffiliate')]
        public ?string $subAffiliate = null,
        /**
         * $events
         */
        #[SerializedName('events')]
        public ?array $events = null
    ) {
    }
}
