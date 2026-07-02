<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2DeviceAttributes
{
    /**
     * The operating system that was running on the device when the order was placed.
     *
     * @var ?string $os
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('os')]
    public ?string $os = null;

    /**
     * The date/time when this device was first seen in the Kount 360 network. Useful to understand whether this is a device with a long history. Supported date/time format is RFC 3339.
     *
     * @var ?\DateTime $firstSeenDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('firstSeenDateTime')]
    public ?\DateTime $firstSeenDateTime = null;

    /**
     * The language that the operating system or app had set at the time the order was placed.
     *
     * @var ?string $language
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('language')]
    public ?string $language = null;

    /**
     * The offset for the device local time zone when compared to GMT (in minutes).
     *
     * @var ?int $timezoneOffset
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('timezoneOffset')]
    public ?int $timezoneOffset = null;

    /**
     * Which Kount SDK was used during the collection process, either iOS or Android.
     *
     * @var ?string $mobileSDKType
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('mobileSdkType')]
    public ?string $mobileSDKType = null;

    /**
     * Whether cookies were enabled in the browser (true) or not (false). Will also be false if it's not applicable, for example, if it is a mobile app.
     *
     * @var ?bool $cookiesEnabled
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('cookiesEnabled')]
    public ?bool $cookiesEnabled = null;

    /**
     * The resolution of the device's screen as the height by the width in number of pixels, delimited by an "x", for example: "1080x1920". If there is no screen, this value will not be returned.
     *
     * @var ?string $screenResolution
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('screenResolution')]
    public ?string $screenResolution = null;

    /**
     * The properties of the IP addresses associated with this device.
     *
     * @var ?array<\Kount\Models\Components\Ip> $ip
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('ip')]
    public ?array $ip = null;

    /**
     * The time local to the device's location as reported by the device, provided in the RFC 3339 date/time format.
     *
     * @var ?\DateTime $localTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('localTime')]
    public ?\DateTime $localTime = null;

    /**
     * The user agent string from the HTTP header of the device collection.
     *
     * @var ?string $userAgent
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('userAgent')]
    public ?string $userAgent = null;

    /**
     * @param  ?string  $os
     * @param  ?\DateTime  $firstSeenDateTime
     * @param  ?string  $language
     * @param  ?int  $timezoneOffset
     * @param  ?string  $mobileSDKType
     * @param  ?bool  $cookiesEnabled
     * @param  ?string  $screenResolution
     * @param  ?array<\Kount\Models\Components\Ip>  $ip
     * @param  ?\DateTime  $localTime
     * @param  ?string  $userAgent
     * @phpstan-pure
     */
    public function __construct(?string $os = null, ?\DateTime $firstSeenDateTime = null, ?string $language = null, ?int $timezoneOffset = null, ?string $mobileSDKType = null, ?bool $cookiesEnabled = null, ?string $screenResolution = null, ?array $ip = null, ?\DateTime $localTime = null, ?string $userAgent = null)
    {
        $this->os = $os;
        $this->firstSeenDateTime = $firstSeenDateTime;
        $this->language = $language;
        $this->timezoneOffset = $timezoneOffset;
        $this->mobileSDKType = $mobileSDKType;
        $this->cookiesEnabled = $cookiesEnabled;
        $this->screenResolution = $screenResolution;
        $this->ip = $ip;
        $this->localTime = $localTime;
        $this->userAgent = $userAgent;
    }
}
