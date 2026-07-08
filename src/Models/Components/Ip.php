<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Ip
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        /**
         * The IP address of the device or, if it's using a proxy, the IP address of the proxy.
         */
        #[SerializedName('address')]
        public ?string $address = null,
        /**
         * The name of the organization that is the owner of IP address or address block.
         */
        #[SerializedName('organization')]
        public ?string $organization = null,
        /**
         * If the device was using a proxy and we were able to pierce the proxy to discover the original device's IP address, contains the device's IP address. If the proxy was not pierced, this property will not be returned.
         */
        #[SerializedName('piercedAddress')]
        public ?string $piercedAddress = null,
        /**
         * The name of the organization that is the owner of IP address or address block.
         */
        #[SerializedName('piercedOrganization')]
        public ?string $piercedOrganization = null
    ) {
    }
}
