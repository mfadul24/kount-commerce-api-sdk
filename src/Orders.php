<?php

declare(strict_types=1);

namespace Kount;

use Kount\Exception\ApiException;
use Kount\Exception\AuthenticationException;
use Kount\Exception\InvalidArgumentException;
use Kount\Exception\MalformedResponseException;
use Kount\Models\Components\CommerceorchestratorV2BatchUpdateReversalsRequest;
use Kount\Models\Components\CommerceorchestratorV2BatchUpdateReversalsResponse;
use Kount\Models\Components\CommerceorchestratorV2GetOrderResponse;
use Kount\Models\Components\CommerceorchestratorV2UpdateOrderResponse;
use Kount\Models\Components\EvaluateOrderRiskResponse;
use Kount\Models\Components\OrderPatchBody;
use Kount\Models\Components\OrderPostBody;
use Kount\Models\Components\RpcStatus;
use Kount\Models\Errors\K360commonV1ErrorResponse;
use Kount\Serialization\SerializerFactory;
use Psr\Http\Message\ResponseInterface;

/**
 * Client for the /v2/orders endpoints.
 *
 * Retry and timeout policy belong to the injected PSR-18 client. The only
 * implicit retry here: a 401 invalidates the cached token, re-authenticates
 * and retries the request exactly once.
 */
class Orders
{
    /**
     * Characters kept of a non-Kount error body (HTML gateway pages, ...)
     * when it is embedded in an exception message; the full body stays on
     * ApiException::$body.
     */
    private const int MESSAGE_BODY_LIMIT = 512;

    private ?string $lastCorrelationId = null;

    public function __construct(private readonly SDKConfiguration $config)
    {
    }

    /**
     * Evaluate an order for fraud risk (POST /v2/orders).
     *
     * @throws Exception\KountException
     */
    public function evaluate(
        OrderPostBody $body,
        ?bool $riskInquiry = null,
        ?bool $excludeDevice = null,
        ?bool $excludeFromPaymentsModel = null,
    ): EvaluateOrderRiskResponse {
        $response = $this->dispatch('POST', '/v2/orders', query: array_filter([
            'riskInquiry' => $riskInquiry,
            'excludeDevice' => $excludeDevice,
            'excludeFromPaymentsModel' => $excludeFromPaymentsModel,
        ], static fn (?bool $v): bool => $v !== null), body: $body);

        return $this->deserialize($response, EvaluateOrderRiskResponse::class);
    }

    /**
     * Retrieve an order (GET /v2/orders/{orderId}).
     *
     * @throws Exception\KountException
     */
    public function get(string $orderId): CommerceorchestratorV2GetOrderResponse
    {
        $response = $this->dispatch('GET', '/v2/orders/' . $this->encodePathSegment($orderId));

        return $this->deserialize($response, CommerceorchestratorV2GetOrderResponse::class);
    }

    /**
     * Update an order (PATCH /v2/orders/{orderId}).
     *
     * @throws Exception\KountException
     */
    public function update(string $orderId, OrderPatchBody $body): CommerceorchestratorV2UpdateOrderResponse
    {
        $response = $this->dispatch('PATCH', '/v2/orders/' . $this->encodePathSegment($orderId), body: $body);

        return $this->deserialize($response, CommerceorchestratorV2UpdateOrderResponse::class);
    }

    /**
     * Batch update reversals (PATCH /v2/orders:batchUpdateReversals).
     *
     * @throws Exception\KountException
     */
    public function batchUpdateReversals(
        CommerceorchestratorV2BatchUpdateReversalsRequest $request,
    ): CommerceorchestratorV2BatchUpdateReversalsResponse {
        $response = $this->dispatch('PATCH', '/v2/orders:batchUpdateReversals', body: $request);

        return $this->deserialize($response, CommerceorchestratorV2BatchUpdateReversalsResponse::class);
    }

    /**
     * The X-Correlation-Id response header of the most recent call made
     * through this instance (Kount's cross-system trace id — success DTOs do
     * not carry it). Null when the last response had none. Not
     * concurrency-safe across a shared instance.
     */
    public function lastCorrelationId(): ?string
    {
        return $this->lastCorrelationId;
    }

    /**
     * @param array<string, bool|int|string> $query
     */
    private function dispatch(string $method, string $path, array $query = [], ?object $body = null): ResponseInterface
    {
        $jsonBody = null;
        if ($body !== null) {
            $jsonBody = SerializerFactory::create()->serialize($body, 'json');
            if ($jsonBody === '[]') {
                // An all-null DTO normalizes to an empty PHP array, which
                // json-encodes as [] — but every spec body is an object.
                $jsonBody = '{}';
            }
        }

        $response = $this->send($method, $path, $query, $jsonBody, $this->config->tokenProvider->getToken());

        if ($response->getStatusCode() === 401) {
            $this->config->logger->info('Kount API answered 401; refreshing token and retrying once.');
            $response = $this->send($method, $path, $query, $jsonBody, $this->config->tokenProvider->forceRefresh());

            if ($response->getStatusCode() === 401) {
                throw new AuthenticationException(
                    'Kount API kept answering 401 after a forced token refresh; check credentials and scope.',
                );
            }
        }

        $correlationId = $response->getHeaderLine('X-Correlation-Id');
        $this->lastCorrelationId = $correlationId === '' ? null : $correlationId;

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            throw $this->toApiException($response);
        }

        return $response;
    }

    /**
     * @param array<string, bool|int|string> $query
     */
    private function send(string $method, string $path, array $query, ?string $jsonBody, string $token): ResponseInterface
    {
        $url = rtrim($this->config->serverUrl, '/') . $path;
        if ($query !== []) {
            $pairs = [];
            foreach ($query as $name => $value) {
                $pairs[$name] = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            }
            $url .= '?' . http_build_query($pairs);
        }

        $request = $this->config->transport->createRequest(
            $method,
            $url,
            headers: [
                'Accept' => 'application/json',
                'User-Agent' => $this->config->userAgent,
            ],
            jsonBody: $jsonBody,
            bearerToken: $token,
        );

        return $this->config->transport->send($request);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $type
     *
     * @return T
     */
    private function deserialize(ResponseInterface $response, string $type): object
    {
        $contentType = $response->getHeader('Content-Type')[0] ?? '';
        $body = (string) $response->getBody();

        if (!str_contains(strtolower($contentType), 'application/json')) {
            throw new MalformedResponseException(sprintf(
                'Expected application/json from the Kount API, got "%s" (status %d).',
                $contentType,
                $response->getStatusCode(),
            ));
        }

        try {
            return SerializerFactory::create()->deserialize($body, $type, 'json');
        } catch (\Throwable $e) {
            throw new MalformedResponseException(
                sprintf('Kount API success response could not be decoded into %s: %s', $type, $e->getMessage()),
                0,
                $e,
            );
        }
    }

    private function toApiException(ResponseInterface $response): ApiException
    {
        $statusCode = $response->getStatusCode();
        $body = (string) $response->getBody();
        $contentType = $response->getHeader('Content-Type')[0] ?? '';

        $errorDetails = null;
        $rpcStatus = null;
        if (str_contains(strtolower($contentType), 'application/json')) {
            try {
                $errorDetails = SerializerFactory::create()->deserialize($body, K360commonV1ErrorResponse::class, 'json');
            } catch (\Throwable) {
                // Fall back to rpc.Status / the raw body.
            }

            // Unknown keys are ignored while deserializing, so the spec's
            // other error shape (rpc.Status — all GET/PATCH/batch errors and
            // POST statuses other than 400/500) yields an all-null K360
            // object. Treat that as a miss and parse rpc.Status instead.
            if ($errorDetails !== null && $errorDetails->correlationId === null && $errorDetails->error === null) {
                $errorDetails = null;
                $rpcStatus = $this->parseRpcStatus($body);
            }
        }

        $message = $rpcStatus->message ?? $errorDetails->error->message ?? $this->snippet($body);

        return new ApiException(
            sprintf('Kount API error (HTTP %d): %s', $statusCode, $message),
            $statusCode,
            $body,
            $response,
            $errorDetails,
            $rpcStatus,
        );
    }

    private function parseRpcStatus(string $body): ?RpcStatus
    {
        $decoded = json_decode($body, associative: true);
        if (!is_array($decoded) || (!isset($decoded['code']) && !isset($decoded['message']))) {
            return null;
        }

        $details = null;
        if (isset($decoded['details']) && is_array($decoded['details'])) {
            /** @var list<array<string, mixed>> $details decoded JSON objects always have string keys */
            $details = array_values(array_filter($decoded['details'], is_array(...)));
        }

        return new RpcStatus(
            code: is_int($decoded['code'] ?? null) ? $decoded['code'] : null,
            message: is_string($decoded['message'] ?? null) ? $decoded['message'] : null,
            details: $details,
        );
    }

    private function snippet(string $body): string
    {
        if (strlen($body) <= self::MESSAGE_BODY_LIMIT) {
            return $body;
        }

        return substr($body, 0, self::MESSAGE_BODY_LIMIT) . '... [truncated]';
    }

    private function encodePathSegment(string $value): string
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException('orderId must not be empty.');
        }

        return rawurlencode($value);
    }
}
