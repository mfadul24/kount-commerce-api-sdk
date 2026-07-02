<?php

declare(strict_types=1);

namespace Kount\Models\Components;

class Account
{
    /**
     * The merchant-provided unique account ID of the user that placed the order. Uniqueness for this property is not enforced.
     *
     * @var ?string $id
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('id')]
    public ?string $id = null;

    /**
     * Merchant-provided categorization of the account.
     *
     * @var ?string $type
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('type')]
    public ?string $type = null;

    /**
     * The date and time that the user's account was created in the ISO 8601 format.
     *
     * @var ?\DateTime $creationDateTime
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('creationDateTime')]
    public ?\DateTime $creationDateTime = null;

    /**
     * The username of the user's account.
     *
     * @var ?string $username
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('username')]
    public ?string $username = null;

    /**
     * A boolean indicating whether the user's account is still active.
     *
     * @var ?bool $accountIsActive
     */
    #[\Symfony\Component\Serializer\Attribute\SerializedName('accountIsActive')]
    public ?bool $accountIsActive = null;

    /**
     * @param  ?string  $id
     * @param  ?string  $type
     * @param  ?\DateTime  $creationDateTime
     * @param  ?string  $username
     * @param  ?bool  $accountIsActive
     * @phpstan-pure
     */
    public function __construct(?string $id = null, ?string $type = null, ?\DateTime $creationDateTime = null, ?string $username = null, ?bool $accountIsActive = null)
    {
        $this->id = $id;
        $this->type = $type;
        $this->creationDateTime = $creationDateTime;
        $this->username = $username;
        $this->accountIsActive = $accountIsActive;
    }
}
