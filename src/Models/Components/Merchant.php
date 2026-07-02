<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Merchant
{
    /**
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     *
     * @var ?string $storeName
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('storeName')]
    public ?string $storeName = null;

    /**
     *
     * @var ?string $websiteUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('websiteUrl')]
    public ?string $websiteUrl = null;

    /**
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     *
     * @var ?string $contactEmail
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('contactEmail')]
    public ?string $contactEmail = null;

    /**
     *
     * @var ?string $contactPhoneNumber
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('contactPhoneNumber')]
    public ?string $contactPhoneNumber = null;

    /**
     * @param  ?string  $name
     * @param  ?string  $storeName
     * @param  ?string  $websiteUrl
     * @param  ?string  $id
     * @param  ?string  $contactEmail
     * @param  ?string  $contactPhoneNumber
     * @phpstan-pure
     */
    public function __construct(?string $name = null, ?string $storeName = null, ?string $websiteUrl = null, ?string $id = null, ?string $contactEmail = null, ?string $contactPhoneNumber = null)
    {
        $this->name = $name;
        $this->storeName = $storeName;
        $this->websiteUrl = $websiteUrl;
        $this->id = $id;
        $this->contactEmail = $contactEmail;
        $this->contactPhoneNumber = $contactPhoneNumber;
    }
}
