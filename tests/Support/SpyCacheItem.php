<?php

declare(strict_types=1);

namespace Kount\Tests\Support;

use Psr\Cache\CacheItemInterface;

final class SpyCacheItem implements CacheItemInterface
{
    public int|\DateInterval|null $recordedTtl = null;

    public function __construct(
        private readonly string $key,
        private mixed $value,
        private readonly bool $hit,
    ) {
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function get(): mixed
    {
        return $this->value;
    }

    public function isHit(): bool
    {
        return $this->hit;
    }

    public function set(mixed $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function expiresAt(?\DateTimeInterface $expiration): static
    {
        return $this;
    }

    public function expiresAfter(int|\DateInterval|null $time): static
    {
        $this->recordedTtl = $time;

        return $this;
    }
}
