# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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
