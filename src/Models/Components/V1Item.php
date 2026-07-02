<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class V1Item
{
    /**
     * The price of the single item in the lowest currency factor. For example, The lowest currency in USD is pennies, so $1.00 would have the value of "100". Must be a natural number including 0.
     *
     * @var ?string $price
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('price')]
    public ?string $price = null;

    /**
     * The description of the item being purchased.
     *
     * @var ?string $description
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('description')]
    public ?string $description = null;

    /**
     * The name of the item being purchased, typically the SKU.
     *
     * @var ?string $name
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('name')]
    public ?string $name = null;

    /**
     * The quantity of the item being purchased.
     *
     * @var ?int $quantity
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('quantity')]
    public ?int $quantity = null;

    /**
     * A high level or generalized description of the item added to the shopping cart.
     *
     * @var ?string $category
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('category')]
    public ?string $category = null;

    /**
     * A lower-level or more specific description of the item added to the shopping cart.
     *
     * @var ?string $subCategory
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('subCategory')]
    public ?string $subCategory = null;

    /**
     * A boolean indicating whether the item being ordered is a physical item or a service (false), or whether it is a digital good or service (true).
     *
     * @var ?bool $isDigital
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isDigital')]
    public ?bool $isDigital = null;

    /**
     * A string containing the item's SKU, when available.
     *
     * @var ?string $sku
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('sku')]
    public ?string $sku = null;

    /**
     * A string containing the item's UPC code, when available.
     *
     * @var ?string $upc
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('upc')]
    public ?string $upc = null;

    /**
     * The item's brand name.
     *
     * @var ?string $brand
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('brand')]
    public ?string $brand = null;

    /**
     * The URL to the page that describes the item in the merchant's store.
     *
     * @var ?string $url
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('url')]
    public ?string $url = null;

    /**
     * The URL to the item's thumbnail image.
     *
     * @var ?string $imageUrl
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('imageUrl')]
    public ?string $imageUrl = null;

    /**
     *
     * @var ?\Kount\Models\Components\PhysicalAttributes $physicalAttributes
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('physicalAttributes')]
    public ?PhysicalAttributes $physicalAttributes = null;

    /**
     * An array of keywords associated with the item.
     *
     * @var ?array<string> $descriptors
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('descriptors')]
    public ?array $descriptors = null;

    /**
     * The merchant-provided unique item ID of the item in the order. Uniqueness for this property is not enforced.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * A boolean indicating whether the item being ordered is a service (true), or whether it is a digital or physical good (false).
     *
     * @var ?bool $isService
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('isService')]
    public ?bool $isService = null;

    /**
     *
     * @var ?\Kount\Models\Components\RecurringDetails $recurring
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('recurring')]
    public ?RecurringDetails $recurring = null;

    /**
     *
     * @var ?string $externalProductId
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('externalProductId')]
    public ?string $externalProductId = null;

    /**
     * @param  ?string  $price
     * @param  ?string  $description
     * @param  ?string  $name
     * @param  ?int  $quantity
     * @param  ?string  $category
     * @param  ?string  $subCategory
     * @param  ?bool  $isDigital
     * @param  ?string  $sku
     * @param  ?string  $upc
     * @param  ?string  $brand
     * @param  ?string  $url
     * @param  ?string  $imageUrl
     * @param  ?\Kount\Models\Components\PhysicalAttributes  $physicalAttributes
     * @param  ?array<string>  $descriptors
     * @param  ?string  $id
     * @param  ?bool  $isService
     * @param  ?\Kount\Models\Components\RecurringDetails  $recurring
     * @param  ?string  $externalProductId
     * @phpstan-pure
     */
    public function __construct(?string $price = null, ?string $description = null, ?string $name = null, ?int $quantity = null, ?string $category = null, ?string $subCategory = null, ?bool $isDigital = null, ?string $sku = null, ?string $upc = null, ?string $brand = null, ?string $url = null, ?string $imageUrl = null, ?PhysicalAttributes $physicalAttributes = null, ?array $descriptors = null, ?string $id = null, ?bool $isService = null, ?RecurringDetails $recurring = null, ?string $externalProductId = null)
    {
        $this->price = $price;
        $this->description = $description;
        $this->name = $name;
        $this->quantity = $quantity;
        $this->category = $category;
        $this->subCategory = $subCategory;
        $this->isDigital = $isDigital;
        $this->sku = $sku;
        $this->upc = $upc;
        $this->brand = $brand;
        $this->url = $url;
        $this->imageUrl = $imageUrl;
        $this->physicalAttributes = $physicalAttributes;
        $this->descriptors = $descriptors;
        $this->id = $id;
        $this->isService = $isService;
        $this->recurring = $recurring;
        $this->externalProductId = $externalProductId;
    }
}
