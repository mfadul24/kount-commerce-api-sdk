# Upgrading

This document lists the breaking changes between released versions and how to
adapt. For moving off the legacy RIS SDK, see [MIGRATION.md](MIGRATION.md)
instead — that is a separate concern.

## 0.1.x → 0.2.0

### Model classes renamed (breaking)

The generated model classes lost their version/product prefixes (`V1`, `V2`,
`K360common`, `Commerceorchestrator`) so they are easier to discover and type.
This is a **rename only** — every property, constructor signature and, crucially,
the JSON wire format (`#[SerializedName]`) is unchanged. Nothing about the bytes
sent to or received from the Kount API changed; only the PHP class names did.

All classes below live under `Kount\Models\Components\`, except
`ErrorResponse`, which is under `Kount\Models\Errors\`.

| Before | After |
| --- | --- |
| `V1Item` | `Item` |
| `K360commonV1Name` | `Name` |
| `K360commonV1Address` | `Address` |
| `K360commonV1Payment` | `Payment` |
| `K360commonV1Shipping` | `Shipping` |
| `K360commonV1Transaction` | `Transaction` |
| `K360commonV1ErrorResponse` | `ErrorResponse` |
| `V2InsightsResponse` | `InsightsResponse` |
| `V2Persona` | `Persona` |
| `V2Segment` | `Segment` |
| `V2SegmentExecuted` | `SegmentExecuted` |
| `V2Set` | `Set` |
| `CommerceorchestratorV2Order` | `Order` |
| `CommerceorchestratorV2Device` | `Device` |
| `CommerceorchestratorV2DeviceAttributes` | `DeviceAttributes` |
| `CommerceorchestratorV2Location` | `Location` |
| `CommerceorchestratorV2Outcome` | `Outcome` |
| `CommerceorchestratorV2PolicyExecuted` | `PolicyExecuted` |
| `CommerceorchestratorV2GetOrderResponse` | `GetOrderResponse` |
| `CommerceorchestratorV2UpdateOrderResponse` | `UpdateOrderResponse` |
| `CommerceorchestratorV2BatchUpdateReversalsRequest` | `BatchUpdateReversalsRequest` |
| `CommerceorchestratorV2BatchUpdateReversalsResponse` | `BatchUpdateReversalsResponse` |

#### How to update

Your imports and any explicit type references are the only things that change.
The names are unambiguous, so a project-wide find-and-replace on the fully
qualified names is safe. For example:

```diff
-use Kount\Models\Components\V1Item;
-use Kount\Models\Components\CommerceorchestratorV2Order;
+use Kount\Models\Components\Item;
+use Kount\Models\Components\Order;

-$item = new V1Item(name: 'Widget', quantity: 2);
+$item = new Item(name: 'Widget', quantity: 2);
```

Response objects follow the same rename — e.g. the value returned by
`$kount->orders->get(...)` is still a `GetOrderResponse`, and
`$response->order` is now an `Order` (was `CommerceorchestratorV2Order`). If you
never named these types explicitly (you accessed them through
`$result->order?->riskInquiry?->decision` and friends), nothing in your code has
to change.

The public method signatures on `Kount\Orders` are unchanged apart from the
renamed parameter type on `batchUpdateReversals(BatchUpdateReversalsRequest $request)`.

### Fluent request builders (new, non-breaking)

The request roots now offer a fluent, discoverable way to build a body. The
existing named-argument constructors keep working exactly as before — the
helpers are sugar over the same objects, not a replacement.

`OrderPostBody`, `OrderPatchBody` and `BatchUpdateReversalsRequest` gained:

- a static entry point — `OrderPostBody::for($merchantOrderId)` (its one
  required field), or `OrderPatchBody::create()` /
  `BatchUpdateReversalsRequest::create()` (no required fields);
- `with*()` setters for optional scalars and nested objects;
- `add*()` appenders for collection fields (`addItem`, `addTransaction`,
  `addFulfillment`, `addPromotion`, `addReversalsUpdate`), each null-initialising
  the underlying array;
- `OrderPostBody::withCustomField($name, $value)` to accrue custom fields one at
  a time.

```php
// Before — still valid
$body = new OrderPostBody(
    merchantOrderId: 'ORDER-4711',
    deviceSessionId: $sess,
    items: [new Item(name: 'Widget', quantity: 2)],
);

// After — equivalent, and easier to build incrementally/conditionally
$body = OrderPostBody::for('ORDER-4711')
    ->withDeviceSession($sess)
    ->addItem(new Item(name: 'Widget', quantity: 2));
```

The builders mutate and return the same instance (`$this`); they are not
immutable `with*`-style copies.
