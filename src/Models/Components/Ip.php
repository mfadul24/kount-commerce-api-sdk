<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Ip
{
    /**
     * The IP address of the device or, if it's using a proxy, the IP address of the proxy.
     *
     * @var ?string $address
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('address')]
    public ?string $address = null;

    /**
     * The name of the organization that is the owner of IP address or address block.
     *
     * @var ?string $organization
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('organization')]
    public ?string $organization = null;

    /**
     * If the device was using a proxy and we were able to pierce the proxy to discover the original device's IP address, contains the device's IP address. If the proxy was not pierced, this property will not be returned.
     *
     * @var ?string $piercedAddress
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('piercedAddress')]
    public ?string $piercedAddress = null;

    /**
     * The name of the organization that is the owner of IP address or address block.
     *
     * @var ?string $piercedOrganization
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('piercedOrganization')]
    public ?string $piercedOrganization = null;

    /**
     * @param  ?string  $address
     * @param  ?string  $organization
     * @param  ?string  $piercedAddress
     * @param  ?string  $piercedOrganization
     * @phpstan-pure
     */
    public function __construct(?string $address = null, ?string $organization = null, ?string $piercedAddress = null, ?string $piercedOrganization = null)
    {
        $this->address = $address;
        $this->organization = $organization;
        $this->piercedAddress = $piercedAddress;
        $this->piercedOrganization = $piercedOrganization;
    }
}
