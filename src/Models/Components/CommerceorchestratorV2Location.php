<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class CommerceorchestratorV2Location
{
    /**
     * A string containing the three-digit US Area Code of the device during collection (based on an IP address match from Neustar).
     *
     * @var ?string $areaCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('areaCode')]
    public ?string $areaCode = null;

    /**
     * The name of the city where the device was reportedly located when the order was placed.
     *
     * @var ?string $city
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('city')]
    public ?string $city = null;

    /**
     * The name of the country where the device was reportedly located when the order was placed.
     *
     * @var ?string $country
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('country')]
    public ?string $country = null;

    /**
     * The country code where the device was reportedly located when the order was placed in the ISO-3166 format.
     *
     * @var ?string $countryCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('countryCode')]
    public ?string $countryCode = null;

    /**
     * A floating point number of the latitude where the device was reportedly located when the order was placed.
     *
     * @var ?float $latitude
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('latitude')]
    public ?float $latitude = null;

    /**
     * A floating point number of the longitude where the device was reportedly located when the order was placed
     *
     * @var ?float $longitude
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('longitude')]
    public ?float $longitude = null;

    /**
     * A string containing the postal code where the device was reportedly located when the order was placed.
     *
     * @var ?string $postalCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('postalCode')]
    public ?string $postalCode = null;

    /**
     * The name of the state or province where the device was reportedly located when the order was placed.
     *
     * @var ?string $region
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('region')]
    public ?string $region = null;

    /**
     * The short code for the state or province where the device was reportedly located when the order was placed.
     *
     * @var ?string $regionCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('regionCode')]
    public ?string $regionCode = null;

    /**
     * The country code reported by the device's locale setting in the HTTP headers, in the ISO-3166 format. For example, "US".
     *
     * @var ?string $localeCountryCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('localeCountryCode')]
    public ?string $localeCountryCode = null;

    /**
     * @param  ?string  $areaCode
     * @param  ?string  $city
     * @param  ?string  $country
     * @param  ?string  $countryCode
     * @param  ?float  $latitude
     * @param  ?float  $longitude
     * @param  ?string  $postalCode
     * @param  ?string  $region
     * @param  ?string  $regionCode
     * @param  ?string  $localeCountryCode
     * @phpstan-pure
     */
    public function __construct(?string $areaCode = null, ?string $city = null, ?string $country = null, ?string $countryCode = null, ?float $latitude = null, ?float $longitude = null, ?string $postalCode = null, ?string $region = null, ?string $regionCode = null, ?string $localeCountryCode = null)
    {
        $this->areaCode = $areaCode;
        $this->city = $city;
        $this->country = $country;
        $this->countryCode = $countryCode;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->postalCode = $postalCode;
        $this->region = $region;
        $this->regionCode = $regionCode;
        $this->localeCountryCode = $localeCountryCode;
    }
}
