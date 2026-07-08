<?php

declare(strict_types=1);

namespace Kount\Models\Components;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AuthorizationStatusGateway
{
    /**
     * @phpstan-pure
     */
    public function __construct(
        #[SerializedName('response')]
        public ?string $response = null,
        #[SerializedName('id')]
        public ?string $id = null
    ) {
    }
}
