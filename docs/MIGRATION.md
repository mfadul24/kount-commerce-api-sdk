# Migrating from Kount/kount-ris-php-sdk (RIS) to Payments Fraud 2.0

This SDK ships a thin facade (`Kount\Legacy\`) so existing RIS consumers can move over with minimal churn, then adopt the typed 2.0 API at their own pace.

## Entry point

| Legacy RIS | This SDK |
| --- | --- |
| `Kount_Ris_Request_Inquiry` + settings/certificates | `Kount\Legacy\Inquiry` (data only) |
| RIS URL + API key / certificate auth | OAuth2 client-credentials via `KountCommerceApi::builder()->setOAuth(...)` |
| `$inquiry->getResponse()` style call | `$risClient->process($inquiry): Response` |

```php
$kount = \Kount\KountCommerceApi::builder()
    ->setOAuth('client-id', 'client-secret')
    ->build();

$ris = new \Kount\Legacy\RisClient($kount);
```

## Request field mapping

| Legacy setter | 2.0 field (OrderPostBody) | Notes |
| --- | --- | --- |
| `setSessionId($id)` | `deviceSessionId` | Must stay unique for at least 30 days |
| `setOrderNumber($no)` | `merchantOrderId` | |
| `setEmail($email)` | `transactions[0].billedPerson.emailAddress` | |
| `setTotal($cents)` | `transactions[0].orderTotal` | Smallest currency unit, as in RIS |
| `setCurrency($iso)` | `transactions[0].currency` | ISO-4217 |
| `setIpAddress($ip)` | `userIp` | |

Anything beyond these fields: build an `OrderPostBody` directly and call `$kount->orders->evaluate()` — the full 2.0 surface (items, fulfillment, payment, custom fields, ...) is typed and autocompletes.

## Response accessor mapping

| Legacy accessor | Source in 2.0 response | Notes |
| --- | --- | --- |
| `getAuto()` / decision char | `Response::getDecision()` | `'A'` / `'D'` / `'R'`, mapped from `order.riskInquiry.decision` |
| — | `Response::getDecisionRaw()` | Unmapped 2.0 value, e.g. `"APPROVE"` |
| `getScore()` | `Response::getScore()` | 2.0 collapses the RIS score and Omniscore into one score; alias of `getOmniscore()` |
| Omniscore | `Response::getOmniscore()` | float 0–99 |
| reason code | `Response::getReason()` | `order.riskInquiry.reasonCode` |
| everything else | `Response::getRaw()` | Full typed `EvaluateOrderRiskResponse` |

## Features that intentionally throw

These legacy capabilities have no Payments Fraud 2.0 equivalent. The facade throws `Kount\Exception\UnsupportedFeatureException` instead of silently ignoring them:

- **Khash payment encoding** (`setKhashPaymentEncoding()`) — send payment data via the typed `transactions[].payment` structures instead.
- **Masked payment tokens / MASK** (`setPaymentMasked()`) — same as above.
- Certificate-based RIS authentication — replaced by OAuth2 client-credentials.

## Error handling

The facade does not translate errors: all `Kount\Exception\KountException` types (`AuthenticationException`, `TransportException`, `ApiException`, `MalformedResponseException`) pass through `RisClient::process()` unchanged. Wrap the call accordingly.

Responses are parsed strictly and fail closed: a decision value outside the known `APPROVE` / `DECLINE` / `REVIEW` vocabulary raises `MalformedResponseException` rather than mapping to a guess. Should Kount ever extend the enum *and* this SDK's models are updated first, `Response::getDecision()` degrades to `null` for values without a legacy letter — `getDecisionRaw()` always exposes the unmapped 2.0 value.

Two deliberate non-checks, both validated server-side by the API instead:

- `getReason()` maps `order.riskInquiry.reasonCode`, which in 2.0 carries *merchant-defined history codes* — not the legacy "why was this decision reached" rationale. For decision rationale inspect `getRaw()->order->riskInquiry->policyManagement`.
- `Inquiry` performs no email/IP format validation (the legacy SDK did); only structural requirements (order number, session id, non-negative total) are enforced client-side.
