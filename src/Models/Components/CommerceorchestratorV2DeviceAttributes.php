<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2DeviceAttributes
{
    /**
     * @param ?array<Ip> $ip
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The operating system that was running on the device when the order was placed.
         */
        #[SerializedName('os')]
        public ?string $os = null,
        /**
         * The date/time when this device was first seen in the Kount 360 network. Useful to understand whether this is a device with a long history. Supported date/time format is RFC 3339.
         */
        #[SerializedName('firstSeenDateTime')]
        public ?\DateTime $firstSeenDateTime = null,
        /**
         * The language that the operating system or app had set at the time the order was placed.
         */
        #[SerializedName('language')]
        public ?string $language = null,
        /**
         * The offset for the device local time zone when compared to GMT (in minutes).
         */
        #[SerializedName('timezoneOffset')]
        public ?int $timezoneOffset = null,
        /**
         * Which Kount SDK was used during the collection process, either iOS or Android.
         */
        #[SerializedName('mobileSdkType')]
        public ?string $mobileSDKType = null,
        /**
         * Whether cookies were enabled in the browser (true) or not (false). Will also be false if it's not applicable, for example, if it is a mobile app.
         */
        #[SerializedName('cookiesEnabled')]
        public ?bool $cookiesEnabled = null,
        /**
         * The resolution of the device's screen as the height by the width in number of pixels, delimited by an "x", for example: "1080x1920". If there is no screen, this value will not be returned.
         */
        #[SerializedName('screenResolution')]
        public ?string $screenResolution = null,
        /**
         * The properties of the IP addresses associated with this device.
         */
        #[SerializedName('ip')]
        public ?array $ip = null,
        /**
         * The time local to the device's location as reported by the device, provided in the RFC 3339 date/time format.
         */
        #[SerializedName('localTime')]
        public ?\DateTime $localTime = null,
        /**
         * The user agent string from the HTTP header of the device collection.
         */
        #[SerializedName('userAgent')]
        public ?string $userAgent = null
    ) {
    }
}
