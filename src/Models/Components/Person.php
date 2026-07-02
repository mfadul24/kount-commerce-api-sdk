<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Person
{
    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Name $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?K360commonV1Name $name = null;

    /**
     * The phone number of the person the order is being shipped to in the E.123 standard format.
     *
     * Fulfillment Classes: All
     *
     * @var ?string $phoneNumber
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('phoneNumber')]
    public ?string $phoneNumber = null;

    /**
     * The email address of the person the order is shipped to.
     *
     * Fulfillment Classes: All
     *
     * @var ?string $emailAddress
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('emailAddress')]
    public ?string $emailAddress = null;

    /**
     *
     * @var ?\Kount\Models\Components\K360commonV1Address $address
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('address')]
    public ?K360commonV1Address $address = null;

    /**
     *
     * @var ?string $dateOfBirth
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('dateOfBirth')]
    public ?string $dateOfBirth = null;

    /**
     * @param  ?\Kount\Models\Components\K360commonV1Name  $name
     * @param  ?string  $phoneNumber
     * @param  ?string  $emailAddress
     * @param  ?\Kount\Models\Components\K360commonV1Address  $address
     * @param  ?string  $dateOfBirth
     * @phpstan-pure
     */
    public function __construct(?K360commonV1Name $name = null, ?string $phoneNumber = null, ?string $emailAddress = null, ?K360commonV1Address $address = null, ?string $dateOfBirth = null)
    {
        $this->name = $name;
        $this->phoneNumber = $phoneNumber;
        $this->emailAddress = $emailAddress;
        $this->address = $address;
        $this->dateOfBirth = $dateOfBirth;
    }
}
