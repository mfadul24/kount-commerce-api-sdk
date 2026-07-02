# Code Review Findings — 2026-07-02

Deep review of the whole package (7 parallel reviewers: auth, core transport, Orders-vs-swagger, models-vs-swagger, legacy facade, tests/CI, packaging). This document is written for **coding agents**: every finding has a stable ID, exact anchors, a concrete failure scenario, a fix specification, and a verification step. Fix findings in ID order within a severity tier unless noted; several findings share a root cause (cross-references given).

Baseline at review time: PHPUnit 34/34 green (`--exclude-group live`), PHPStan `level: max` zero errors (no baseline file), ECS clean, `composer validate --strict` clean. Keep all four gates green after every fix.

The API contract of record is `docs/swagger.json`. Line anchors reference the state at commit `7896b9e`; re-locate by symbol name if lines have drifted.

---

## Severity: High

### F1 — Builder call-order bug silently swaps the sandbox token endpoint for production

- **Where:** `src/KountCommerceApiBuilder.php:88` (`setOAuth()` body), interacting with `useSandbox()` at `:122-128` and `build()` fallback at `:148`.
- **Problem:** `setOAuth(..., ?string $tokenUrl = null)` **unconditionally** assigns `$this->tokenUrl = $tokenUrl`. `useSandbox(?string $tokenUrl)` assigns `$this->tokenUrl` only when non-null. Consequence: the call order
  ```php
  KountCommerceApi::builder()
      ->useSandbox('https://login-sandbox.example/oauth2/app/v1/token')
      ->setOAuth('id', 'secret')          // tokenUrl: null clobbers the sandbox URL
      ->build();
  ```
  silently resets `tokenUrl` to `null`, and `build()` falls back to `KountCommerceApi::TOKEN_URL_PRODUCTION`. Sandbox credentials get POSTed to the production Okta endpoint. Order-dependent, no error, no warning.
- **Related default-pairing gap:** there is a `TOKEN_URL_PRODUCTION` constant but **no `TOKEN_URL_SANDBOX`** (`src/KountCommerceApi.php:36`), so even the *correct* call order `useSandbox()` without an explicit token URL builds "sandbox API host + production token endpoint".
- **Fix spec:**
  1. In `setOAuth()`, guard the assignment: `if ($tokenUrl !== null) { $this->tokenUrl = $tokenUrl; }`.
  2. Add `KountCommerceApi::TOKEN_URL_SANDBOX` (value currently unknown/unverified — mirror the production constant's "unverified, override via builder" docblock) and make `useSandbox()` default `$this->tokenUrl` to it **only when the caller has not already set a token URL explicitly** (track explicit sets with a flag or compare against null).
  3. Document precedence in both docblocks.
- **Verify:** new builder unit test: `useSandbox('X')` then `setOAuth(...)` → the ClientCredentialsTokenProvider must POST to `X` (assert via MockHttpClient request URI). Second test: `setOAuth(..., tokenUrl: 'Y')` then `useSandbox()` must keep `Y`.

### F2 — The spec's `default → rpc.Status` error schema is never mapped; `errorDetails` becomes misleading

- **Where:** `src/Orders.php:181-188` (`toApiException()`); dead model `src/Models/Components/RpcStatus.php` (zero references outside its own file).
- **Contract:** per `docs/swagger.json`, only `POST /v2/orders` declares typed `400`/`500` bodies of `k360common.v1.ErrorResponse`. **GET `/v2/orders/{orderId}`, PATCH `/v2/orders/{orderId}`, and PATCH `/v2/orders:batchUpdateReversals` declare ONLY `default → rpc.Status`** (`{code:int, message:string, details:Any[]}`). POST also uses `rpc.Status` for every status other than 200/400/500 (403, 404, 409, …).
- **Problem:** `toApiException()` always deserializes into `K360commonV1ErrorResponse`. Symfony's ObjectNormalizer allows extra attributes by default, so an rpc.Status body **deserializes without error** into a K360 object whose `correlationId` and `error` are both null. Consumers checking `if ($e->errorDetails)` get `true`, then read all-nulls; the real `code`/`message`/`details` are silently discarded — for GET/PATCH/batch that means *every* error's structured details are lost.
- **Fix spec:**
  1. In `toApiException()`, attempt `K360commonV1ErrorResponse` first; treat it as a **miss** when both `correlationId` and `error` are null after parsing.
  2. On miss, attempt `RpcStatus` (revive the dead model; check its property names against the spec's `rpc.Status`: `code` int32, `message` string, `details` array of `Any`).
  3. Extend `Kount\Exception\ApiException` with a nullable `?RpcStatus $rpcStatus` readonly property (additive, keep `errorDetails` untouched for BC), and only set `errorDetails` when it actually parsed with content — never attach an empty object.
  4. Prefer `rpcStatus->message`, then `errorDetails->error->message`, then raw body for the exception message.
- **Verify:** add fixture `tests/fixtures/error-rpc-status.json` (`{"code":5,"message":"order not found","details":[]}`), integration tests: `get()` returning 404 with that body → `ApiException` with `statusCode=404`, `errorDetails === null`, `rpcStatus->message === 'order not found'`. Also assert the POST 400 K360 path still populates `errorDetails` (existing test must stay green).
- **Cross-ref:** F8 (the `Any` model inside `details` is itself lossy — fix independently).

### F3 — `X-Correlation-Id` is unrecoverable on success responses

- **Where:** `src/Orders.php:151-173` (`deserialize()` returns only the DTO; the `ResponseInterface` is dropped).
- **Contract:** `docs/swagger.json` documents the `X-Correlation-Id` response header on `POST /v2/orders` **200** (and on 400/500). It is Kount's cross-system trace id. No success DTO (`EvaluateOrderRiskResponse`, `CommerceorchestratorV2GetOrderResponse`, `CommerceorchestratorV2UpdateOrderResponse`, `CommerceorchestratorV2BatchUpdateReversalsResponse`) carries a correlation id property — verified by grep.
- **Problem:** on the happy path (approved/declined orders — exactly the ones disputed later) the correlation id cannot be obtained by any consumer. On errors it survives (`ApiException::$response` + K360 body `correlationId`), so the gap is success-only.
- **Fix spec (choose the minimal-BC option):** add a `private ?string $lastCorrelationId` to `Orders`, set it in `dispatch()` from `$response->getHeaderLine('X-Correlation-Id')` (null when absent), and expose `public function lastCorrelationId(): ?string`. Document in README (Error handling / auditability section) that it refers to the most recent call on that `Orders` instance and is not concurrency-safe across shared instances. (Alternative considered: per-op result wrappers — rejected for churn; do NOT change return types.)
- **Verify:** integration test queuing a 200 with header `X-Correlation-Id: 2438ac3c-...` → after `evaluate()`, `lastCorrelationId()` returns it; after a subsequent response without the header, it returns null.

### F4 — `customFields` free-form object is non-functional (data loss both directions)

- **Where:** `src/Models/Components/OrderPostBodyCustomFields.php:8` and `src/Models/Components/GetOrderResponseOrderCustomFields.php:7` — both are empty classes (zero properties, empty constructor); parents `OrderPostBody::$customFields`, `GetOrderResponseOrder::$customFields`.
- **Contract:** spec `customFields` is `type: object` with **arbitrary merchant-defined keys** whose values are date/boolean/string/number (see the spec example `{"keyNumber":42,"keyBoolean":true,...}`).
- **Problem:** with an empty class there is no way to set any outbound custom field, and inbound custom fields are silently dropped by ObjectNormalizer (unknown keys ignored). The spec's primary extensibility field is dead weight.
- **Fix spec:** delete both empty wrapper classes; retype the parent properties as `?array $customFields` with docblock `@var ?array<string, bool|int|float|string> $customFields` (keep `#[SerializedName('customFields')]`). Symfony serializes a non-empty string-keyed PHP array to a JSON object natively. Guard the empty case: an empty array would emit `[]` — either document "omit instead of empty" or apply the F5 fix which also covers this.
- **Verify:** round-trip test: `new OrderPostBody(merchantOrderId: 'M', customFields: ['keyNumber' => 42, 'keyString' => 'v'])` serializes to `"customFields":{"keyNumber":42,"keyString":"v"}`; deserializing a GetOrder fixture containing `customFields` yields the same array. Grep for remaining references to the deleted classes (docblocks, tests).

---

## Severity: Medium

### F5 — Empty object DTOs serialize to `[]` instead of `{}`

- **Where:** `src/Serialization/SerializerFactory.php:42-49` (SKIP_NULL_VALUES + JsonEncoder); concrete trigger `src/Orders.php:80` — `batchUpdateReversals(new CommerceorchestratorV2BatchUpdateReversalsRequest())` (all-null DTO).
- **Problem:** an all-null DTO normalizes to an empty PHP array; `json_encode([])` emits JSON **array** `[]`, but the spec types every body as `object`. A strict grpc-gateway backend (which the `rpc.Status`/protobuf naming implies) may reject `[]`. The wire body of the batch op is currently untested (`tests/Integration/OrdersTest.php:97-110` asserts only method/URI).
- **Fix spec:** in `Orders::dispatch()` (single choke point for request bodies), after `serialize()`, replace an exact `'[]'` result with `'{}'`. (Do it at this seam rather than a global `JSON_FORCE_OBJECT`, which would corrupt genuine list fields like `items`/`transactions`.) Add a code comment explaining PHP's empty-array/object ambiguity.
- **Verify:** integration test asserting `(string) $request->getBody() === '{}'` for an empty batch request, plus an existing-style test proving a body with `reversalsUpdates` still serializes as a JSON object with an array property.

### F6 — Pre-send validation throws native `\InvalidArgumentException`, escaping the `KountException` marker

- **Where:** `src/KountCommerceApiBuilder.php:155` (no credentials configured), `src/Orders.php:204` (`encodePathSegment` empty orderId), `src/Auth/ClientCredentialsTokenProvider.php:41-43` (empty credentials), `src/Auth/StaticTokenProvider.php:17-19` (empty token), `src/Legacy/Inquiry.php:110-118` (missing orderNumber/sessionId).
- **Problem:** `KountException`'s docblock promises "catch (KountException) for all failure modes" (`src/Exception/KountException.php`), but every pre-send validation error bypasses the marker.
- **Fix spec:** add `src/Exception/InvalidArgumentException.php`:
  ```php
  class InvalidArgumentException extends \InvalidArgumentException implements KountException {}
  ```
  Replace all five throw sites (it remains catchable as native `\InvalidArgumentException` — no BC break). Update the README exception table row for `\InvalidArgumentException` → `Kount\Exception\InvalidArgumentException`.
- **Verify:** existing validation tests keep passing (they expect `\InvalidArgumentException`, which the subclass satisfies); add one assertion that the thrown instance is also a `KountException`.

### F7 — Unbounded raw response bodies embedded in exception *messages*

- **Where:** `src/Orders.php:190-193` (`$message = $errorDetails->error->message ?? $body`), `src/Auth/ClientCredentialsTokenProvider.php:96-102` (token endpoint non-2xx message embeds `$body`).
- **Problem:** when the error body is not parseable Kount JSON (gateway/WAF HTML 502 pages, proxies), the entire body — possibly multi-KB and containing PII — is interpolated into the exception message, which lands in logs and stack traces. The full body is *already* preserved on the typed `ApiException::$body` property; the message doesn't need it.
- **Fix spec:** add a small private/shared helper (e.g. `Orders::snippet(string $body): string` and the same inline in the token provider) that trims to ~512 chars and appends `'… [truncated]'` when longer. Use it in both message construction sites. Do not truncate `ApiException::$body`.
- **Verify:** test with a 502 body > 2KB → `ApiException::getMessage()` length bounded, `$e->body` retains the full payload. Same for the token endpoint's `AuthenticationException`.

### F8 — `Any` (protobuf any) mis-generated: literal `additionalProperties` property

- **Where:** `src/Models/Components/Any.php:21`.
- **Problem:** spec `Any` = `{ "@type": string }` **plus `additionalProperties: {}`** (arbitrary extra keys at the object root). The generator produced a literal property named `additionalProperties` with `#[SerializedName('additionalProperties')]`; real extra keys are never captured. `Any` is the item type of `rpc.Status.details`, so error detail payloads won't round-trip (compounds F2).
- **Fix spec (pragmatic):** since `Any` is only read (never sent), the minimal fix is: remove the bogus `additionalProperties` property and keep `atType` (`@type`); add `public ?array $extra = null` populated by a tiny custom denormalizer registered in `SerializerFactory` (implements `DenormalizerInterface`, `supportsDenormalization` for `Any::class`, copies all keys except `@type` into `$extra`). If that's judged too heavy relative to value, downgrade: delete the misleading property and document `Any` as `@type`-only (lossy) in its docblock — but then say so in F2's `details` handling.
- **Verify:** unit test deserializing `{"@type":"type.googleapis.com/google.rpc.ErrorInfo","reason":"SCOPE"}` → `atType` set and (if implemented) `extra['reason'] === 'SCOPE'`.

### F9 — Strict type enforcement aborts whole-response parsing on numeric-for-string drift

- **Where:** `src/Serialization/SerializerFactory.php:42-61` (no type coercion for string-typed props); affected fields: every uint64-as-string amount (`V1Item::$price`, `Credit::$amount`, `Tax::$taxAmount`/`$outOfStateTaxAmount`, `Discount::$amount`, `K360commonV1Transaction::$subtotal`/`$orderTotal`, shipping amounts, `Note::$timestamp` int64-string).
- **Problem:** the spec types these as JSON strings, but real gateways commonly emit bare numbers. AbstractObjectNormalizer enforces the declared `string` type, throws `NotNormalizableValueException`, and `Orders::deserialize()` converts that into `MalformedResponseException` — one numeric amount field kills the entire (otherwise valid) response. Note int→float **is** coerced natively, so `omniscore` is safe.
- **Fix spec:** the cleanest lever is a scoped denormalizer: a small `NumericStringDenormalizer`-style decorator is overkill; instead enable weak scalar coercion only during **de**normalization by adding `AbstractObjectNormalizer::DISABLE_TYPE_ENFORCEMENT => true`?? — NO: that switch disables too much (arrays/objects). Preferred: register a custom denormalizer only for the affected classes' string props is still heavy. Pragmatic accepted approach: add a context-processing custom `scalar` denormalizer that casts int|float → string when the target type is string (implement `DenormalizerInterface` with `supportsDenormalization($data, $type) : $type === 'string' && is_int($data)||is_float($data)` — note Symfony consults denormalizers for scalars when using ObjectNormalizer property hydration only via `AbstractObjectNormalizer::validateAndDenormalize`, which checks attribute denormalizers; if this proves unreachable in the installed Symfony version, fall back to documenting the strictness in README and keeping fail-closed behavior). **Time-box this; if the serializer hook doesn't bite, convert this finding to a documented limitation + add the drift test as `@group` skipped-with-reason.**
- **Verify:** deserialize an evaluate fixture where `"orderTotal": 1999` (number) — target: hydrates to `'1999'` (string) without throwing; if the documented-limitation fallback is taken, the test instead pins `MalformedResponseException` so the behavior is at least explicit.

### F10 — `Legacy\Response::getDecision()` match is not future-proof; `setTotal()` accepts negatives

- **Where:** `src/Legacy/Response.php:43-49`; `src/Legacy/Inquiry.php:63-68,123`.
- **Problem (a):** the `match` covers Approve/Decline/Review/null with no `default`. If Kount adds a 4th enum case and the enum is extended, `getDecision()` throws `\UnhandledMatchError` — a bare `\Error`, NOT a `KountException`, breaking the documented facade error contract. (Unknown *wire* strings already fail earlier as `MalformedResponseException` — that posture is correct; this is about future enum extension in-code.)
- **Problem (b):** spec `orderTotal` is `string` / `format: uint64`, "natural number, which includes 0". `setTotal(-100)` produces `"orderTotal":"-100"` and a confusing server-side rejection.
- **Fix spec:** (a) add `default => null` to the match (degrade gracefully into the legacy contract; `getDecisionRaw()` still exposes the new value). (b) in `setTotal()`, throw `Kount\Exception\InvalidArgumentException` (after F6) when `$totalInCents < 0`.
- **Verify:** new `tests/Unit/Legacy/ResponseTest.php` covering all four match arms (see F12) — the `default` arm can be exercised once F12's fixtures exist; `InquiryTest::testNegativeTotalRejected`.

### F11 — `StaticTokenProvider::$token` missing `#[\SensitiveParameter]`

- **Where:** `src/Auth/StaticTokenProvider.php:15` (constructor parameter).
- **Problem:** the parameter holds a live bearer credential; without the attribute it appears verbatim in stack-trace args (e.g. from the empty-check throw on `:17-19`). `clientSecret` (`ClientCredentialsTokenProvider.php:33`) and both builder secret params (`KountCommerceApiBuilder.php:80,104`) are correctly marked — this one was missed.
- **Fix spec:** add `#[\SensitiveParameter]` to the parameter. One-line change.
- **Verify:** PHPStan/ECS green; optional reflection assertion in `StaticTokenProviderTest`.

### F12 — Test coverage gaps on the risky seams (consolidated)

Add the following tests (each is small; do them together in one PR after F1–F10 land, since several pin the *fixed* behavior):

1. **rpc.Status error fixture + mapping** — covered by F2's verify step. (`tests/fixtures/error-rpc-status.json`, `OrdersTest`)
2. **Boolean `false` query param on the wire** — `evaluate($body, excludeDevice: false)` → URI contains `excludeDevice=false`. Guards the deliberate `!== null` filter at `src/Orders.php:43` against a regression to truthy `array_filter`.
3. **`TransportException` from the token endpoint** — queue a `MockNetworkException` for the token POST → currently surfaces as `TransportException`, which contradicts `TokenProvider`'s `@throws AuthenticationException`-only docblock (`src/Auth/TokenProvider.php:14,22`). DECIDE and pin: either (recommended) keep the type and extend the interface docblock with `@throws TransportException`, or wrap into `AuthenticationException` with the transport error as previous. Update `README` exception table if behavior changes.
4. **Unknown enum value from the API** — evaluate fixture with `"decision": "ESCALATE"` → assert `MalformedResponseException` (documents the fail-closed posture; also add a note to `docs/MIGRATION.md`'s error section).
5. **Dedicated `ResponseTest` for the legacy facade** — all decision arms (A/D/R/null), non-null `getReason()`, `getDecisionRaw()`; plus an unhappy-path `RisClientTest` proving a `KountException` from `Orders` passes through `process()` unchanged.
6. **401-retry through a second verb** — one `[401, 200]` retry test via `get()` (retry lives in shared `dispatch()`, but pin it per-verb once).
7. **Token edge cases** — `expires_in: 0` → no cache write (`SpyCachePool::$recordedTtls` empty) and refetch on second `getToken()`; token endpoint `503` → `AuthenticationException` message contains `503`.
8. **204/empty-body 2xx** — currently raises `MalformedResponseException` (content-type check); pin it so the behavior is explicit.

### F13 — Release/versioning process gap (no tags, no CHANGELOG, hardcoded version)

- **Where:** `src/SDKConfiguration.php:17` (`SDK_VERSION = '0.1.0'`, feeds the User-Agent at `:27`); repo has zero git tags; no `CHANGELOG.md`; composer.json has no `extra.branch-alias`.
- **Problem:** Packagist derives versions from git tags — with none, only `dev-main` is installable, and nothing ties the hardcoded constant to a released tag (silent drift).
- **Fix spec:** create `CHANGELOG.md` (Keep-a-Changelog format, `## [0.1.0]` initial entry); add `"extra": {"branch-alias": {"dev-main": "0.1.x-dev"}}` to composer.json; document a release checklist (bump `SDK_VERSION` ↔ create matching `vX.Y.Z` tag) — natural home: a short `CONTRIBUTING.md` (see F14). Tagging `v0.1.0` itself is a human/publish decision — prepare, don't push tags autonomously.
- **Verify:** `composer validate --strict` stays clean.

---

## Severity: Low

### F14 — Public-package governance docs missing
`CONTRIBUTING.md` (PR/branch conventions + the F13 release checklist + SemVer statement) and `SECURITY.md` (private vulnerability-report contact — this is a fraud/payments SDK) are absent; composer.json lacks `homepage` and `support` (`issues`/`source`) keys and `authors[0]` has no email. Add all three when the public repo URL is known.

### F15 — `expires_in` missing/zero silently disables all caching
`src/Auth/ClientCredentialsTokenProvider.php:118-127`: absent/0/non-numeric `expires_in` → `ttl=0` → no PSR-6 write, memo instantly stale → **every API call re-authenticates** (safe but a silent perf cliff). Fix: when the parsed value is 0/absent, log a warning via an injected PSR-3 logger (note: the provider currently has no logger — accept a `?LoggerInterface` ctor param defaulting null) and/or clamp to a small floor (e.g. 60s → ttl 0 stays, but memo window `time()+60` keeps single-request reuse). Also add F12.7's test.

### F16 — Cache-hit memo window depends on an undocumented invariant
`src/Auth/ClientCredentialsTokenProvider.php:53-58`: on a PSR-6 hit the memo expiry is `time()+60`, correct **only because** the stored TTL already subtracted the 60s skew. Any other writer of the same cache key that stores full `expires_in` would cause the memo to serve past real expiry. Minimal fix: document the invariant at the write site (`:124`) and hit site; better: store `['token' => ..., 'expiresAt' => ...]` in the pool and honor the real expiry.

### F17 — Persistent-401 `AuthenticationException` carries no diagnostics
`src/Orders.php:97-106`: the second-401 throw has a static message — no status/body/response/correlation-id; bad-scope vs bad-credentials vs rpc.Status-401 are indistinguishable. Fix: include a body snippet (F7 helper) and correlation-id header in the message, or add a `?ResponseInterface` property to `AuthenticationException`.

### F18 — `Transport::createRequest` silently prefers `jsonBody` over `formBody`
`src/Http/Transport.php:61-69` (`elseif`): passing both discards `formBody`. Throw `Kount\Exception\InvalidArgumentException` when both are non-null, or document the precedence in the docblock. No internal caller passes both today.

### F19 — Credential precedence undocumented
`src/KountCommerceApiBuilder.php:143-152`: explicit `setTokenProvider()`/`setSecurity()` always beats `setOAuth()` regardless of call order. Sensible, but the class docblock (`:18-21`) presents the three as interchangeable. Document "explicit provider > OAuth" in the docblock and README.

### F20 — Entry point mutability
`src/KountCommerceApi.php:38`: `public Orders $orders` is not readonly and the class is not final. Make it `public readonly` (set in constructor — already is) and consider `final class`.

### F21 — CI hardening
`.github/workflows/ci.yml:14`: matrix is 8.2/8.3/8.4 while composer allows `>=8.2` unbounded and the local runtime is PHP 8.5 — add `'8.5'` to the matrix. No `--prefer-lowest` leg exercises the `^6.4 || ^7.0` Symfony floor — add one matrix entry with `dependency-versions: lowest` (ramsey/composer-install supports it). Optional: a `composer audit` step.

### F22 — Doc nits
- README PSR-6 example (`README.md:56-62`) imports `Symfony\Component\Cache\Adapter\FilesystemAdapter`, but `symfony/cache` is require-dev only — add "requires `composer require symfony/cache`" next to the sample.
- `Legacy\Response::getReason()` maps `riskInquiry.reasonCode`, which per spec is *merchant-defined history codes*, not the legacy "why was this decision reached" reason. Add a docblock + `docs/MIGRATION.md` note pointing rationale-seekers to `getRaw()->order->riskInquiry->policyManagement`.
- Legacy facade performs no email/IPv4 format validation (`Inquiry.php:53-58,80-85`) — deliberate (API validates server-side); state that stance in `docs/MIGRATION.md`.
- `token_type` from the OAuth response is ignored (assumed Bearer) — acceptable for this fixed API; note in the provider docblock.

---

## Explicitly accepted (do NOT "fix")

- **Unverified prod/sandbox hosts + Okta `/v1/token` path** — documented in README and code comments; resolved only by the gated live smoke test with real credentials.
- **Mutable generated model DTOs** (public typed props, no readonly) — deferred by design decision.
- **Retry policy delegated to the injected PSR-18 client** (spec's `x-speakeasy-retries` intentionally dropped); the SDK's only implicit retry is 401→forceRefresh→once.
- **`getScore()` aliasing `getOmniscore()`** — 2.0 collapses the legacy score; revisit only with sandbox evidence.
- **PSR-6 get/set race on the token key** — benign for bearer tokens.
- **composer.lock git-ignored** — conventional for a library; CI resolves fresh.

## Requirements scorecard (review baseline)

| Req | Verdict | Req | Verdict |
| --- | --- | --- | --- |
| R1 OAuth2 CC | VERIFIED | R10 Legacy facade | VERIFIED |
| R2 PSR-6 TTL−60s | VERIFIED | R11 UnsupportedFeature | VERIFIED |
| R3 POST typed decision | VERIFIED | R12 deviceSessionId | VERIFIED |
| R4 GET typed | VERIFIED | R13 Docs | PARTIAL (F13, F14, F22) |
| R5 PATCH typed | VERIFIED | R14 Tests green, no secrets | VERIFIED (gaps: F12) |
| R6 PSR-18/17 only | VERIFIED | R15 Gated smoke test | VERIFIED |
| R7 Typed DTOs | PARTIAL (F4, F8) | R16 PHPStan max + ECS | VERIFIED |
| R8 Exception hierarchy | PARTIAL (F6) | R17 Packagist metadata | VERIFIED |
| R9 401-retry-once | VERIFIED | | |

**Swagger conformance:** requests fully conformant (paths, verbs, `:batchUpdateReversals` colon, `rawurlencode` path params, `false`-preserving boolean query params, required bodies). Responses partially non-conformant until F2 (rpc.Status), F3 (X-Correlation-Id), F4/F8 (free-form objects) are fixed.

## Suggested fix batches (one PR each)

1. **Auth/builder safety:** F1, F11, F17, F19 (+ their tests).
2. **Response contract:** F2, F3, F8 (+ fixtures/tests) — the swagger-conformance PR.
3. **Serialization:** F4, F5, F9 (+ round-trip tests).
4. **Exception contract:** F6, F7, F18 (+ README table update).
5. **Legacy hardening:** F10 + F12.5.
6. **Test/CI sweep:** remaining F12 items, F21.
7. **Docs/process:** F13, F14, F15 (logger decision), F16, F20, F22.

After every batch: `composer lint && composer stan && composer test` must be green; PHPStan stays at `level: max` with **zero baseline**.
