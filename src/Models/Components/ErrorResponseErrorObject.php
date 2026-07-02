<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class ErrorResponseErrorObject
{
    /**
     * Response code
     *
     * @var ?int $code
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('code')]
    public ?int $code = null;

    /**
     * Response message
     *
     * @var ?string $message
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('message')]
    public ?string $message = null;

    /**
     * @param  ?int  $code
     * @param  ?string  $message
     * @phpstan-pure
     */
    public function __construct(?int $code = null, ?string $message = null)
    {
        $this->code = $code;
        $this->message = $message;
    }
}
