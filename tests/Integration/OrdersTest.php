<?php

declare(strict_types=1);

namespace Kount\Tests\Integration;

use Kount\Exception\ApiException;
use Kount\Exception\KountException;
use Kount\Exception\MalformedResponseException;
use Kount\Exception\TransportException;
use Kount\KountCommerceApi;
use Kount\Models\Components\CommerceorchestratorV2BatchUpdateReversalsRequest;
use Kount\Models\Components\OrderPatchBody;
use Kount\Models\Components\OrderPostBody;
use Kount\Models\Components\PaymentsDecisionPaymentsDecision;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use Kount\Tests\Support\MockNetworkException;
use Nyholm\Psr7\Request;
use PHPUnit\Framework\TestCase;

/**
 * Full-SDK tests against a mocked PSR-18 client: request shapes, response
 * hydration and the exception contract for all four order operations.
 */
final class OrdersTest extends TestCase
{
    use BuildsResponses;

    private const SERVER = 'https://api.sandbox.test/commerce';

    private MockHttpClient $http;

    private KountCommerceApi $sdk;

    protected function setUp(): void
    {
        $this->http = new MockHttpClient();
        $this->sdk = KountCommerceApi::builder()
            ->setClient($this->http)
            ->setOAuth('client-id', 'client-secret')
            ->setServerUrl(self::SERVER)
            ->build();
    }

    public function testEvaluateSendsPostAndHydratesDecision(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('evaluate-success.json')),
        );

        $result = $this->sdk->orders->evaluate(
            new OrderPostBody(merchantOrderId: 'M-1001', deviceSessionId: 'sess-1'),
            riskInquiry: true,
        );

        $apiRequest = $this->http->requests[1];
        self::assertSame('POST', $apiRequest->getMethod());
        self::assertSame(self::SERVER . '/v2/orders?riskInquiry=true', (string) $apiRequest->getUri());
        self::assertSame('application/json', $apiRequest->getHeaderLine('Content-Type'));
        self::assertStringContainsString('"merchantOrderId":"M-1001"', (string) $apiRequest->getBody());

        self::assertSame(PaymentsDecisionPaymentsDecision::Approve, $result->order?->riskInquiry?->decision);
    }

    public function testGetSendsGetWithEncodedOrderId(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('get-success.json')),
        );

        $result = $this->sdk->orders->get('order/1');

        $apiRequest = $this->http->requests[1];
        self::assertSame('GET', $apiRequest->getMethod());
        self::assertSame(self::SERVER . '/v2/orders/order%2F1', (string) $apiRequest->getUri());
        self::assertSame('0f8ki2qmxky1lu2h', $result->order?->orderId);
    }

    public function testUpdateSendsPatchWithBody(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('update-success.json')),
        );

        $result = $this->sdk->orders->update('0f8ki2qmxky1lu2h', new OrderPatchBody(merchantOrderId: 'M-1001'));

        $apiRequest = $this->http->requests[1];
        self::assertSame('PATCH', $apiRequest->getMethod());
        self::assertSame(self::SERVER . '/v2/orders/0f8ki2qmxky1lu2h', (string) $apiRequest->getUri());
        self::assertSame('M-1001', $result->merchantOrderId);
    }

    public function testBatchUpdateReversalsSendsPatchToActionPath(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('batch-success.json')),
        );

        $result = $this->sdk->orders->batchUpdateReversals(new CommerceorchestratorV2BatchUpdateReversalsRequest());

        $apiRequest = $this->http->requests[1];
        self::assertSame('PATCH', $apiRequest->getMethod());
        self::assertSame(self::SERVER . '/v2/orders:batchUpdateReversals', (string) $apiRequest->getUri());
        self::assertSame('{}', (string) $apiRequest->getBody(), 'an all-null DTO must serialize to a JSON object, not []');
        self::assertSame([], $result->errors);
    }

    public function testFalseBooleanQueryParamStaysOnTheWire(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(200, $this->fixture('evaluate-success.json')),
        );

        $this->sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'), excludeDevice: false);

        self::assertSame(
            self::SERVER . '/v2/orders?excludeDevice=false',
            (string) $this->http->requests[1]->getUri(),
        );
    }

    public function testBadRequestThrowsApiExceptionWithTypedErrorDetails(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(400, $this->fixture('error-400.json')),
        );

        try {
            $this->sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'));
            self::fail('expected ApiException');
        } catch (ApiException $e) {
            self::assertSame(400, $e->statusCode);
            self::assertNotNull($e->errorDetails);
            self::assertNotNull($e->errorDetails->error);
            self::assertSame('merchantOrderId is required', $e->errorDetails->error->message);
            self::assertSame('b1f2b6e0-1111-2222-3333-444455556666', $e->errorDetails->correlationId);
            self::assertStringContainsString('merchantOrderId is required', $e->getMessage());
        }
    }

    public function testRpcStatusErrorBodyIsMappedToTypedRpcStatus(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(404, $this->fixture('error-rpc-status.json')),
        );

        try {
            $this->sdk->orders->get('missing-order');
            self::fail('expected ApiException');
        } catch (ApiException $e) {
            self::assertSame(404, $e->statusCode);
            self::assertNull($e->errorDetails, 'an rpc.Status body must not surface as an all-null K360 object');
            self::assertNotNull($e->rpcStatus);
            self::assertSame(5, $e->rpcStatus->code);
            self::assertSame('order not found', $e->rpcStatus->message);
            self::assertSame('type.googleapis.com/google.rpc.ErrorInfo', $e->rpcStatus->details[0]['@type'] ?? null);
            self::assertSame('ORDER_NOT_FOUND', $e->rpcStatus->details[0]['reason'] ?? null);
            self::assertStringContainsString('order not found', $e->getMessage());
        }
    }

    public function testLastCorrelationIdComesFromTheMostRecentResponse(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            new \Nyholm\Psr7\Response(200, [
                'Content-Type' => 'application/json',
                'X-Correlation-Id' => '2438ac3c-37eb-4902-adef-ed16b4431030',
            ], $this->fixture('get-success.json')),
            $this->jsonResponse(200, $this->fixture('get-success.json')),
        );

        $this->sdk->orders->get('abc');
        self::assertSame('2438ac3c-37eb-4902-adef-ed16b4431030', $this->sdk->orders->lastCorrelationId());

        $this->sdk->orders->get('abc');
        self::assertNull($this->sdk->orders->lastCorrelationId(), 'a response without the header must reset the value');
    }

    public function testRetriesOnceAfter401OnGet(): void
    {
        $this->http->queue(
            $this->tokenResponse('stale'),
            $this->jsonResponse(401, '{}'),
            $this->tokenResponse('fresh'),
            $this->jsonResponse(200, $this->fixture('get-success.json')),
        );

        $result = $this->sdk->orders->get('abc');

        self::assertSame('0f8ki2qmxky1lu2h', $result->order?->orderId);
        self::assertSame('Bearer fresh', $this->http->requests[3]->getHeaderLine('Authorization'));
    }

    public function testServerErrorWithoutJsonBodyStillThrowsApiException(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            new \Nyholm\Psr7\Response(502, [
                'Content-Type' => 'text/html',
            ], '<html>Bad Gateway</html>'),
        );

        try {
            $this->sdk->orders->get('abc');
            self::fail('expected ApiException');
        } catch (ApiException $e) {
            self::assertSame(502, $e->statusCode);
            self::assertNull($e->errorDetails);
            self::assertSame('<html>Bad Gateway</html>', $e->body);
        }
    }

    public function testHugeNonJsonErrorBodyIsTruncatedInTheMessageButKeptOnTheException(): void
    {
        $hugeBody = str_repeat('x', 3000);
        $this->http->queue(
            $this->tokenResponse(),
            new \Nyholm\Psr7\Response(502, [
                'Content-Type' => 'text/html',
            ], $hugeBody),
        );

        try {
            $this->sdk->orders->get('abc');
            self::fail('expected ApiException');
        } catch (ApiException $e) {
            self::assertLessThan(700, strlen($e->getMessage()), 'raw bodies must not blow up the exception message');
            self::assertStringContainsString('[truncated]', $e->getMessage());
            self::assertSame($hugeBody, $e->body, 'the full body must stay available on the exception');
        }
    }

    public function testNetworkFailureThrowsTransportException(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            new MockNetworkException(new Request('GET', 'https://api.sandbox.test')),
        );

        $this->expectException(TransportException::class);
        $this->sdk->orders->get('abc');
    }

    public function testNonJsonSuccessBodyThrowsMalformedResponseException(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            new \Nyholm\Psr7\Response(200, [
                'Content-Type' => 'text/html',
            ], '<html>login page</html>'),
        );

        $this->expectException(MalformedResponseException::class);
        $this->sdk->orders->get('abc');
    }

    public function testEmptyBody2xxThrowsMalformedResponseException(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            new \Nyholm\Psr7\Response(204),
        );

        // Pins the fail-closed posture: the spec always promises a JSON body,
        // so a bodyless 2xx is treated as malformed rather than ignored.
        $this->expectException(MalformedResponseException::class);
        $this->sdk->orders->get('abc');
    }

    public function testUnknownDecisionEnumValueFailsClosed(): void
    {
        $body = (string) json_encode([
            'version' => '0.0.1',
            'order' => [
                'orderId' => 'o-1',
                'riskInquiry' => [
                    'decision' => 'ESCALATE',
                ],
            ],
        ]);
        $this->http->queue($this->tokenResponse(), $this->jsonResponse(200, $body));

        $this->expectException(MalformedResponseException::class);
        $this->sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'));
    }

    public function testNumericValueForStringTypedAmountFailsClosed(): void
    {
        // Documented limitation: the spec types amounts as strings and the
        // serializer enforces that strictly; numeric drift is rejected.
        $body = (string) json_encode([
            'version' => '0.0.1',
            'order' => [
                'orderId' => 'o-1',
                'transactions' => [
                    [
                        'orderTotal' => 1999,
                    ],
                ],
            ],
        ]);
        $this->http->queue($this->tokenResponse(), $this->jsonResponse(200, $body));

        $this->expectException(MalformedResponseException::class);
        $this->sdk->orders->get('o-1');
    }

    public function testEveryFailureModeIsCatchableAsKountException(): void
    {
        $this->http->queue(
            $this->tokenResponse(),
            $this->jsonResponse(500, $this->fixture('error-400.json')),
        );

        try {
            $this->sdk->orders->get('abc');
            self::fail('expected a KountException');
        } catch (KountException $e) {
            self::assertInstanceOf(ApiException::class, $e);
        }
    }

    public function testEmptyOrderIdIsRejectedBeforeAnyNetworkCall(): void
    {
        try {
            $this->sdk->orders->get('  ');
            self::fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            self::assertInstanceOf(KountException::class, $e, 'validation errors must carry the marker interface');
            self::assertSame(0, $this->http->sentCount(), 'validation must fire before token fetch or API call');
        }
    }
}
