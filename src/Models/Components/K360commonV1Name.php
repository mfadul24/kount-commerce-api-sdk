<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class K360commonV1Name
{
    /**
     * The first name of the person.
     *
     * @var ?string $first
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('first')]
    public ?string $first = null;

    /**
     * The name the person would like to be addressed by.
     *
     * @var ?string $preferred
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('preferred')]
    public ?string $preferred = null;

    /**
     * The family name of the person.
     *
     * @var ?string $family
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('family')]
    public ?string $family = null;

    /**
     * The middle name of the person.
     *
     * @var ?string $middle
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('middle')]
    public ?string $middle = null;

    /**
     * The prefix of the name of the person.
     *
     * @var ?string $prefix
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('prefix')]
    public ?string $prefix = null;

    /**
     * The suffix of the name of the person.
     *
     * @var ?string $suffix
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('suffix')]
    public ?string $suffix = null;

    /**
     * @param  ?string  $first
     * @param  ?string  $preferred
     * @param  ?string  $family
     * @param  ?string  $middle
     * @param  ?string  $prefix
     * @param  ?string  $suffix
     * @phpstan-pure
     */
    public function __construct(?string $first = null, ?string $preferred = null, ?string $family = null, ?string $middle = null, ?string $prefix = null, ?string $suffix = null)
    {
        $this->first = $first;
        $this->preferred = $preferred;
        $this->family = $family;
        $this->middle = $middle;
        $this->prefix = $prefix;
        $this->suffix = $suffix;
    }
}
