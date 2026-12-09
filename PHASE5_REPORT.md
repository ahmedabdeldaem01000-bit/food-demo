# Foodify Phase 5 — Payment gateway foundation and regression fixes

## Source and scope

Base: the uploaded `foodify-phase4.zip` archive from December 6, 2026. The `.env`, `vendor/`, and `node_modules/` directories are not included in the archive, so no local secrets or machine-specific dependencies are carried into this delivery.

This delivery addresses the five failures reported by the user and starts the planned payment-domain refactor. Existing storefront routes and PayPal callback URLs are retained.

## Regression failures addressed

| Test failure from the supplied run | Change |
|---|---|
| Cart JSON serialized `10.0` as integer `10` and `200.0` as `200` | Cart mutation JSON responses now use `JSON_PRESERVE_ZERO_FRACTION`, keeping monetary values as decimal JSON numbers. |
| Admin login test expected the Filament login route, but the storefront login handler redirected back to the previous URL (`/`) | Admin credentials now redirect explicitly to `filament.admin.auth.login`; the storefront guard remains unauthenticated. |
| Profile coupon page returned HTTP 500 because `$cartCount` was undefined | `CartService::countFor()` supplies a single aggregate count, and `UserController::profilePage()` passes it explicitly to the profile view. |

The two profile failures were the same undefined-variable defect in the account page and are fixed by the same change. A profile regression test also verifies that the count is the sum of cart item quantities, not merely the number of cart rows.

## Payment-domain changes

### Responsibility boundaries

- `PaymentGateway` defines the provider boundary for checkout creation, capture, webhook verification, and webhook capture normalization.
- `PayPalGateway` contains PayPal SDK setup, request payloads, idempotency use, capture parsing, webhook signature verification, and provider-specific webhook parsing.
- `PaymentService` owns order creation, database-backed checkout orchestration, ownership/expiry rules, money validation, coupon-use accounting, and locked/idempotent settlement.
- `CheckoutPricingService` normalizes requested quantities, locks and reads product prices from the database, validates discounts, adds the configured delivery fee, and generates immutable order-item price snapshots.
- `GatewayCheckout` and `GatewayCapture` normalize provider values before they reach the payment domain.
- `PaypalService` remains temporarily as a deprecated wrapper for existing code that constructs the old service directly. Application controllers now use `PaymentService`.

### Currency and delivery fee

- Storefront/order currency defaults to `EGP` through `STOREFRONT_CURRENCY`.
- The default configured delivery fee remains `30.00` EGP and is included in `orders.amount` at checkout.
- `orders.amount` and `orders.currency` represent the full customer order total in EGP.
- `orders.gateway_amount` and `orders.gateway_currency` represent the amount actually sent to the selected provider.
- PayPal defaults to USD using `PAYPAL_CURRENCY=USD`. A conversion value must be explicitly configured with `PAYPAL_EGP_PER_USD`. Same-currency amounts use the provider currency's supported decimal precision, including zero-decimal HUF, JPY, and TWD. The checkout is rejected with a validation error when the rate is missing or invalid; no amount is silently treated as USD and no rate is invented.
- Existing PayPal rows are backfilled into the generic gateway reference columns. Legacy `paypal_order_id` and `paypal_capture_id` remain populated for compatibility and existing reports.

### Network timeout and idempotency

`config/paypal.php` now exposes `timeout`, `connect_timeout`, and `max_retries`, sourced from `PAYPAL_TIMEOUT`, `PAYPAL_CONNECT_TIMEOUT`, and `PAYPAL_MAX_RETRIES`. The adapter adds deterministic, order-scoped PayPal request idempotency keys before create-order and capture POST requests. This means repeated attempts for the same local order reuse the provider key, while the SDK can safely retry supported network/5xx/429 failures using that key.

## Migration

New migration:

`database/migrations/2026_12_06_093000_add_provider_neutral_payment_references.php`

It adds provider-scoped order reference uniqueness, provider-scoped payment transaction uniqueness, and gateway amount/currency snapshots. It backfills legacy PayPal identifiers and copies the exact historic `orders.amount`/`orders.currency` into provider snapshots, because Phase 4 already stored those values in the currency sent to PayPal.

Run:

```powershell
php artisan migrate
php artisan optimize:clear
```

## Environment configuration

Required for PayPal checkout when the storefront is priced in EGP:

```env
STOREFRONT_CURRENCY=EGP
DELIVERY_FEE=30.00
PAYPAL_MODE=sandbox
PAYPAL_CURRENCY=USD
PAYPAL_EGP_PER_USD=
PAYPAL_TIMEOUT=20
PAYPAL_CONNECT_TIMEOUT=5
PAYPAL_MAX_RETRIES=2
```

Fill `PAYPAL_EGP_PER_USD` with the exchange rate approved for the merchant's PayPal checkout policy. Do not copy a guessed or stale rate into production. PayPal's current REST currency-code documentation lists the supported request currencies; EGP is not in that REST API currency table, so this adapter converts EGP order totals to the configured PayPal currency instead of sending EGP as if it were supported. See: https://developer.paypal.com/reference/currency-codes/

## Tests and validation status

The user's Phase 4 run reported **55 passed and 5 failed**. Regression code and test expectations were updated in this source tree for all five failures. Additional payment tests now reflect the EGP order total, delivery fee, provider amount/currency snapshots, explicit FX conversion, missing-rate rejection, and idempotency-key usage, including a repeated capture-attempt check that verifies the same PayPal order reuses the same deterministic key.

The uploaded Phase 4 archive does not contain `vendor/`; Composer is not available in the current build container. Therefore PHPUnit could not be re-executed here. PHP syntax validation passed for 267 PHP files across the project. Composer/npm manifests and the PHPUnit XML file also passed structural parsing. This is syntax validation only, not a claim that the runtime test suite passed.

No real PayPal sandbox order, capture, or webhook was executed. A real integration run still requires valid sandbox credentials, a webhook ID, the explicit conversion rate, and an externally reachable webhook URL.

## Not included in this Phase 5 foundation

- Paymob and InstaPay adapters. The provider contract is ready for additional adapters, but merchant API credentials and the required InstaPay confirmation workflow are not present in the supplied source archive.
- Production FX-rate sourcing. The application deliberately requires a configured rate rather than retrieving an unreviewed third-party rate implicitly.
- Live payment execution or live merchant credential testing.
