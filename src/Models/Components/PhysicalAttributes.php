<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class PhysicalAttributes
{
    /**
     * The color of the item, when there are different color options.
     *
     * @var ?string $color
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('color')]
    public ?string $color = null;

    /**
     * The size of the item, when there are different size options
     *
     * @var ?string $size
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('size')]
    public ?string $size = null;

    /**
     * The item's weight and units.
     *
     * @var ?string $weight
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('weight')]
    public ?string $weight = null;

    /**
     * The item's height and units.
     *
     * @var ?string $height
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('height')]
    public ?string $height = null;

    /**
     * The item's width and units.
     *
     * @var ?string $width
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('width')]
    public ?string $width = null;

    /**
     * The item's depth and units.
     *
     * @var ?string $depth
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('depth')]
    public ?string $depth = null;

    /**
     * @param  ?string  $color
     * @param  ?string  $size
     * @param  ?string  $weight
     * @param  ?string  $height
     * @param  ?string  $width
     * @param  ?string  $depth
     * @phpstan-pure
     */
    public function __construct(?string $color = null, ?string $size = null, ?string $weight = null, ?string $height = null, ?string $width = null, ?string $depth = null)
    {
        $this->color = $color;
        $this->size = $size;
        $this->weight = $weight;
        $this->height = $height;
        $this->width = $width;
        $this->depth = $depth;
    }
}
