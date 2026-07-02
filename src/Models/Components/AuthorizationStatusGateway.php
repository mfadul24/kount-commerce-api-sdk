<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class AuthorizationStatusGateway
{
    /**
     *
     * @var ?string $response
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('response')]
    public ?string $response = null;

    /**
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * @param  ?string  $response
     * @param  ?string  $id
     * @phpstan-pure
     */
    public function __construct(?string $response = null, ?string $id = null)
    {
        $this->response = $response;
        $this->id = $id;
    }
}
