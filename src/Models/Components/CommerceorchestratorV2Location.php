<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CommerceorchestratorV2Location
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * A string containing the three-digit US Area Code of the device during collection (based on an IP address match from Neustar).
         */
        #[SerializedName('areaCode')]
        public ?string $areaCode = null,
        /**
         * The name of the city where the device was reportedly located when the order was placed.
         */
        #[SerializedName('city')]
        public ?string $city = null,
        /**
         * The name of the country where the device was reportedly located when the order was placed.
         */
        #[SerializedName('country')]
        public ?string $country = null,
        /**
         * The country code where the device was reportedly located when the order was placed in the ISO-3166 format.
         */
        #[SerializedName('countryCode')]
        public ?string $countryCode = null,
        /**
         * A floating point number of the latitude where the device was reportedly located when the order was placed.
         */
        #[SerializedName('latitude')]
        public ?float $latitude = null,
        /**
         * A floating point number of the longitude where the device was reportedly located when the order was placed
         */
        #[SerializedName('longitude')]
        public ?float $longitude = null,
        /**
         * A string containing the postal code where the device was reportedly located when the order was placed.
         */
        #[SerializedName('postalCode')]
        public ?string $postalCode = null,
        /**
         * The name of the state or province where the device was reportedly located when the order was placed.
         */
        #[SerializedName('region')]
        public ?string $region = null,
        /**
         * The short code for the state or province where the device was reportedly located when the order was placed.
         */
        #[SerializedName('regionCode')]
        public ?string $regionCode = null,
        /**
         * The country code reported by the device's locale setting in the HTTP headers, in the ISO-3166 format. For example, "US".
         */
        #[SerializedName('localeCountryCode')]
        public ?string $localeCountryCode = null
    ) {
    }
}
