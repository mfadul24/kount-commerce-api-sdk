<?php

declare(strict_types=1);

namespace Kount\Tests\Support;

use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;

/**
 * Minimal in-memory PSR-6 pool that records the TTL passed to
 * expiresAfter(), so tests can assert the expires_in - 60s skew.
 */
final class SpyCachePool implements CacheItemPoolInterface
{
    /** @var array<string, SpyCacheItem> */
    private array $items = [];

    /** @var array<string, int|\DateInterval|null> */
    public array $recordedTtls = [];

    public function getItem(string $key): CacheItemInterface
    {
        return $this->items[$key] ?? new SpyCacheItem($key, null, false);
    }

    /**
     * @param array<string> $keys
     *
     * @return iterable<string, CacheItemInterface>
     */
    public function getItems(array $keys = []): iterable
    {
        foreach ($keys as $key) {
            yield $key => $this->getItem($key);
        }
    }

    public function hasItem(string $key): bool
    {
        return isset($this->items[$key]);
    }

    public function clear(): bool
    {
        $this->items = [];

        return true;
    }

    public function deleteItem(string $key): bool
    {
        unset($this->items[$key]);

        return true;
    }

    /**
     * @param array<string> $keys
     */
    public function deleteItems(array $keys): bool
    {
        foreach ($keys as $key) {
            $this->deleteItem($key);
        }

        return true;
    }

    public function save(CacheItemInterface $item): bool
    {
        if (!$item instanceof SpyCacheItem) {
            return false;
        }

        $this->items[$item->getKey()] = new SpyCacheItem($item->getKey(), $item->get(), true);
        $this->recordedTtls[$item->getKey()] = $item->recordedTtl;

        return true;
    }

    public function saveDeferred(CacheItemInterface $item): bool
    {
        return $this->save($item);
    }

    public function commit(): bool
    {
        return true;
    }
}
