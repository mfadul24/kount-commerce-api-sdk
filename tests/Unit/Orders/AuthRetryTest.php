<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Orders;

use Kount\Exception\AuthenticationException;
use Kount\KountCommerceApi;
use Kount\Models\Components\OrderPostBody;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Proves the single implicit retry: a 401 forces a token refresh and the
 * request is re-sent exactly once; a second 401 surfaces as
 * AuthenticationException.
 */
final class AuthRetryTest extends TestCase
{
    use BuildsResponses;

    private MockHttpClient $http;

    private KountCommerceApi $sdk;

    protected function setUp(): void
    {
        $this->http = new MockHttpClient();
        $this->sdk = KountCommerceApi::builder()
            ->setClient($this->http)
            ->setOAuth('client-id', 'client-secret')
            ->build();
    }

    public function testRefreshesTokenAndRetriesExactlyOnceOn401(): void
    {
        $this->http->queue(
            $this->tokenResponse('stale-token'),
            $this->jsonResponse(401, '{}'),
            $this->tokenResponse('fresh-token'),
            $this->jsonResponse(200, $this->fixture('evaluate-success.json')),
        );

        $result = $this->sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'));

        self::assertSame('M-1001', $result->order?->merchantOrderId);
        self::assertSame(4, $this->http->sentCount());
        self::assertSame('Bearer stale-token', $this->http->requests[1]->getHeaderLine('Authorization'));
        self::assertSame('Bearer fresh-token', $this->http->requests[3]->getHeaderLine('Authorization'));
        self::assertSame(
            (string) $this->http->requests[1]->getBody(),
            (string) $this->http->requests[3]->getBody(),
            'the retried request must carry the identical body',
        );
    }

    public function testSecond401ThrowsAuthenticationExceptionWithoutFurtherRetries(): void
    {
        $this->http->queue(
            $this->tokenResponse('t1'),
            $this->jsonResponse(401, '{}'),
            $this->tokenResponse('t2'),
            $this->jsonResponse(401, '{}'),
        );

        try {
            $this->sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'));
            self::fail('expected AuthenticationException');
        } catch (AuthenticationException) {
            // 2 token calls + 2 API calls, nothing more: retried exactly once.
            self::assertSame(4, $this->http->sentCount());
        }
    }
}
