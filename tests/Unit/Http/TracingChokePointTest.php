<?php

declare(strict_types=1);

namespace Kount\Tests\Unit\Http;

use Kount\Http\SensitiveDataRedactor;
use Kount\KountCommerceApi;
use Kount\Models\Components\OrderPostBody;
use Kount\Tests\Support\BuildsResponses;
use Kount\Tests\Support\MockHttpClient;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Locks the guarantees a consumer's PSR-18 tracing decorator relies on:
 *
 *  - a single choke point — the OAuth token POST and the order call both flow
 *    through the one injected client, so one decorator captures both;
 *  - rewind-safety — after the decorator reads each response body, the SDK
 *    still deserializes the response (the (string) cast re-reads the seekable
 *    stream from the start).
 */
final class TracingChokePointTest extends TestCase
{
    use BuildsResponses;

    public function testDecoratorSeesTokenPostAndOrderCallAndSdkStillParses(): void
    {
        $http = new MockHttpClient();
        $http->queue(
            $this->tokenResponse('live-token'),
            $this->jsonResponse(200, $this->fixture('evaluate-success.json')),
        );

        $tracer = new class($http, new SensitiveDataRedactor()) implements ClientInterface {
            /** @var list<array{method: string, uri: string, requestHeaders: array<array-key, array<string>>, requestBody: ?string, status: int, responseBody: ?string, durationSeconds: float}> */
            public array $traces = [];

            public function __construct(
                private readonly ClientInterface $inner,
                private readonly SensitiveDataRedactor $redactor,
            ) {
            }

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                $requestBody = (string) $request->getBody();

                $start = microtime(true);
                $response = $this->inner->sendRequest($request);
                $duration = microtime(true) - $start;

                $this->traces[] = [
                    'method' => $request->getMethod(),
                    'uri' => (string) $request->getUri(),
                    'requestHeaders' => $this->redactor->redactHeaders($request->getHeaders()),
                    'requestBody' => $this->redactor->redactBody($requestBody),
                    'status' => $response->getStatusCode(),
                    'responseBody' => $this->redactor->redactBody((string) $response->getBody()),
                    'durationSeconds' => $duration,
                ];

                return $response;
            }
        };

        $sdk = KountCommerceApi::builder()
            ->setClient($tracer)
            ->setOAuth('client-id', 'client-secret')
            ->build();

        $result = $sdk->orders->evaluate(new OrderPostBody(merchantOrderId: 'M-1001'));

        // The SDK parsed the response even though the decorator already read its body.
        self::assertSame('M-1001', $result->order?->merchantOrderId);

        // One choke point: token POST + order POST, in order.
        self::assertCount(2, $tracer->traces);
        [$tokenTrace, $orderTrace] = $tracer->traces;

        self::assertSame('POST', $tokenTrace['method']);
        self::assertStringContainsString('/v1/token', $tokenTrace['uri']);
        self::assertStringContainsString('grant_type=client_credentials', (string) $tokenTrace['requestBody']);

        self::assertSame('POST', $orderTrace['method']);
        self::assertStringContainsString('/v2/orders', $orderTrace['uri']);

        // No live credential survived redaction anywhere in the trace.
        self::assertSame(['***'], $tokenTrace['requestHeaders']['Authorization']);
        self::assertSame(['***'], $orderTrace['requestHeaders']['Authorization']);
        self::assertStringNotContainsString('live-token', json_encode($tracer->traces, JSON_THROW_ON_ERROR));
    }
}
