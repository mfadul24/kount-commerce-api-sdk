<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Advertising
{
    /**
     *
     * @var ?string $channel
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('channel')]
    public ?string $channel = null;

    /**
     *
     * @var ?\Kount\Models\Components\AdvertisingCampaign $campaign
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('campaign')]
    public ?AdvertisingCampaign $campaign = null;

    /**
     *
     * @var ?string $affiliate
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('affiliate')]
    public ?string $affiliate = null;

    /**
     *
     * @var ?string $subAffiliate
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('subAffiliate')]
    public ?string $subAffiliate = null;

    /**
     * $events
     *
     * @var ?array<\Kount\Models\Components\AdvertisingEvent> $events
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('events')]
    public ?array $events = null;

    /**
     * @param  ?string  $channel
     * @param  ?\Kount\Models\Components\AdvertisingCampaign  $campaign
     * @param  ?string  $affiliate
     * @param  ?string  $subAffiliate
     * @param  ?array<\Kount\Models\Components\AdvertisingEvent>  $events
     * @phpstan-pure
     */
    public function __construct(?string $channel = null, ?AdvertisingCampaign $campaign = null, ?string $affiliate = null, ?string $subAffiliate = null, ?array $events = null)
    {
        $this->channel = $channel;
        $this->campaign = $campaign;
        $this->affiliate = $affiliate;
        $this->subAffiliate = $subAffiliate;
        $this->events = $events;
    }
}
