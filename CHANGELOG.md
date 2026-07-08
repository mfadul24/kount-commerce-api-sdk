# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0] - 2026-07-09

Initial release.

### Added

- Typed client for the Kount 360 Commerce APIs (Payments Fraud 2.0):
  `evaluate`, `get`, `update`, `batchUpdateReversals` on `/v2/orders`.
- PSR-18/PSR-17 transport with `php-http/discovery` fallback; retry and
  timeout policy stay with the injected client.
- OAuth2 client-credentials flow with optional PSR-6 token caching and a
  single implicit 401 → refresh → retry. Both credential shapes are
  supported: a discrete client id/secret pair
  (`KountCommerceApiBuilder::setOAuth()` /
  `ClientCredentialsTokenProvider::fromClientCredentials()`) and Kount's
  pre-encoded Basic **API key** — a ready-made base64 of
  `clientId:clientSecret`, as issued to Digistore24 and other tenants that
  never receive a discrete pair (`KountCommerceApiBuilder::setApiKey()` /
  `ClientCredentialsTokenProvider::fromApiKey()`). The key is used verbatim as
  the `Basic` header — no decoding or splitting.
- Fluent request builders on `OrderPostBody`, `OrderPatchBody` and
  `BatchUpdateReversalsRequest`: static `for()`/`create()` entry points,
  `with*()` setters, `add*()` collection appenders, and
  `OrderPostBody::withCustomField()`. The named-argument constructors work
  unchanged; the builders are additive sugar over the same objects.
- Typed error documents on `ApiException`: `errorDetails`
  (K360 error, POST 400/500) and `rpcStatus` (google.rpc.Status, all other
  error bodies); `X-Correlation-Id` of the last response via
  `Orders::lastCorrelationId()`.
- Exception marker interface `Kount\Exception\KountException` covering every
  failure mode, including pre-send validation
  (`Kount\Exception\InvalidArgumentException`).
- Request-tracing infrastructure. `Kount\Http\SensitiveDataRedactor` masks the
  `Authorization` header (Basic and Bearer) and any JSON body key containing
  `token`, so a PSR-18 tracing/logging decorator can capture duration, request
  body and response body without recording a live credential. Every outbound
  call — the OAuth token `POST` and the order calls — flows through the single
  injected client, so one decorator sees them all; the SDK's `(string)`
  response reads leave a seekable stream intact for both the trace and the SDK.
  The decorator itself stays consumer-owned; see the "Tracing outbound
  requests" section of the README.
- Legacy RIS migration facade (`Kount\Legacy\RisClient`, `Inquiry`,
  `Response`).

[0.1.0]: https://github.com/mfadul24/kount-commerce-api-sdk/releases/tag/v0.1.0
