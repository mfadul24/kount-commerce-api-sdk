<?php

declare(strict_types=1);

namespace Kount\Tests\Support;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Queue-based PSR-18 test double. Records every request it sends; queued
 * \Throwable entries are thrown instead of returned.
 */
final class MockHttpClient implements ClientInterface
{
    /** @var list<ResponseInterface|\Throwable> */
    private array $queue = [];

    /** @var list<RequestInterface> */
    public array $requests = [];

    public function queue(ResponseInterface|\Throwable ...$items): void
    {
        foreach ($items as $item) {
            $this->queue[] = $item;
        }
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;

        $next = array_shift($this->queue);
        if ($next === null) {
            throw new \LogicException('MockHttpClient queue is empty for ' . $request->getMethod() . ' ' . (string) $request->getUri());
        }

        if ($next instanceof \Throwable) {
            throw $next;
        }

        return $next;
    }

    public function sentCount(): int
    {
        return count($this->requests);
    }
}
