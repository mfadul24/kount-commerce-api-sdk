# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Request-tracing infrastructure. `Kount\Http\SensitiveDataRedactor` masks the
  `Authorization` header (Basic and Bearer) and any JSON body key containing
  `token`, so a PSR-18 tracing/logging decorator can capture duration, request
  body and response body without recording a live credential. Every outbound
  call — the OAuth token `POST` and the order calls — already flows through the
  single injected client, so one decorator sees them all; the SDK's `(string)`
  response reads leave a seekable stream intact for both the trace and the SDK.
  The decorator itself stays consumer-owned; see the "Tracing outbound
  requests" section of the README.
- Support for Kount's pre-encoded Basic **API key** credential shape (a single
  ready-made base64 of `clientId:clientSecret`, as issued to Digistore24 and
  other tenants that never receive a discrete id/secret pair):
  `KountCommerceApiBuilder::setApiKey()` and
  `ClientCredentialsTokenProvider::fromApiKey()`. The key is used verbatim as
  the `Basic` header — no decoding or splitting — and otherwise behaves exactly
  like `setOAuth()` (same token endpoint, `401 → refresh → retry`, PSR-6 cache).
- Fluent request builders on `OrderPostBody`, `OrderPatchBody` and
  `BatchUpdateReversalsRequest`: static `for()`/`create()` entry points,
  `with*()` setters, `add*()` collection appenders, and
  `OrderPostBody::withCustomField()`. The named-argument constructors are
  unchanged; the builders are additive sugar over the same objects.

### Changed

- **BREAKING:** `ClientCredentialsTokenProvider`'s public constructor was
  replaced by the named constructors `fromClientCredentials()` and
  `fromApiKey()`; direct `new ClientCredentialsTokenProvider(...)` calls must
  migrate. The `KountCommerceApiBuilder` API (`setOAuth()`, `setApiKey()`) is
  unchanged.
- **BREAKING:** Model classes lost their `V1`/`V2`/`K360common`/
  `Commerceorchestrator` prefixes (e.g. `V1Item` → `Item`,
  `CommerceorchestratorV2Order` → `Order`,
  `K360commonV1ErrorResponse` → `ErrorResponse`). Rename only — properties,
  constructor signatures and the JSON wire format are unchanged. See
  [docs/UPGRADING.md](docs/UPGRADING.md) for the full table and steps.

## [0.1.0] - 2026-07-02

Initial release.

### Added

- Typed client for the Kount 360 Commerce APIs (Payments Fraud 2.0):
  `evaluate`, `get`, `update`, `batchUpdateReversals` on `/v2/orders`.
- PSR-18/PSR-17 transport with `php-http/discovery` fallback; retry and
  timeout policy stay with the injected client.
- OAuth2 client-credentials flow with optional PSR-6 token caching and a
  single implicit 401 → refresh → retry.
- Typed error documents on `ApiException`: `errorDetails`
  (K360 error, POST 400/500) and `rpcStatus` (google.rpc.Status, all other
  error bodies); `X-Correlation-Id` of the last response via
  `Orders::lastCorrelationId()`.
- Exception marker interface `Kount\Exception\KountException` covering every
  failure mode, including pre-send validation
  (`Kount\Exception\InvalidArgumentException`).
- Legacy RIS migration facade (`Kount\Legacy\RisClient`, `Inquiry`,
  `Response`).
