<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class K360commonV1Address
{
    /**
     * The first line of the address.
     *
     * @var ?string $line1
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('line1')]
    public ?string $line1 = null;

    /**
     * The second line of the address.
     *
     * @var ?string $line2
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('line2')]
    public ?string $line2 = null;

    /**
     * The city of the address.
     *
     * @var ?string $city
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('city')]
    public ?string $city = null;

    /**
     * The state or province of the address.
     *
     * @var ?string $region
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('region')]
    public ?string $region = null;

    /**
     * The country code of the address in the ISO-3166 format.
     *
     * @var ?string $countryCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('countryCode')]
    public ?string $countryCode = null;

    /**
     * The postal code of the address.
     *
     * @var ?string $postalCode
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('postalCode')]
    public ?string $postalCode = null;

    /**
     * @param  ?string  $line1
     * @param  ?string  $line2
     * @param  ?string  $city
     * @param  ?string  $region
     * @param  ?string  $countryCode
     * @param  ?string  $postalCode
     * @phpstan-pure
     */
    public function __construct(?string $line1 = null, ?string $line2 = null, ?string $city = null, ?string $region = null, ?string $countryCode = null, ?string $postalCode = null)
    {
        $this->line1 = $line1;
        $this->line2 = $line2;
        $this->city = $city;
        $this->region = $region;
        $this->countryCode = $countryCode;
        $this->postalCode = $postalCode;
    }
}
