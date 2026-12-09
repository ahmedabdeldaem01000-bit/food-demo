# Phase 6: PayPal payment stability

This phase hardens the existing PayPal checkout. It does not add another payment provider.

## Checkout idempotency

- A checkout fingerprint is calculated from the authenticated customer, normalized cart quantities, storefront currency, discount code, and provider.
- The customer row is locked while an order reservation is created, and the database has a unique nullable fingerprint constraint.
- One active pending PayPal order is allowed per customer. Repeating the same cart/discount resumes the stored approval URL; a different cart cannot open a second active order while the first PayPal order remains live.
- Create/capture requests use deterministic PayPal request IDs. If a network error occurs after PayPal may have processed a request, the local order remains pending so a retry reuses the same request ID instead of creating an unrelated order.

## Approval, cancellation, and settlement

A browser redirect to the PayPal cancel URL only proves that the buyer returned without finishing the site flow. It does not prove PayPal voided its remote order. The local order and coupon reservation therefore remain pending until their configured expiry or a verified PayPal webhook reports a definitive failure/reversal. The cart is not deleted on this redirect.

The web and API success callbacks capture only the order identified by the PayPal token. The capture must be `COMPLETED`, include a transaction ID, match the stored gateway amount and currency, and, when supplied, match the local order reference. A mismatch is logged and is not recorded as a payment.

Payment row creation, order completion, coupon usage increment, and cart reconciliation run transactionally. The cart reconciliation subtracts the purchased quantities from current cart quantities and uses `cart_cleared_at` to make repeated callbacks/webhooks idempotent. It does not delete products that were added in larger quantities after checkout.

## Webhook events

Configure the PayPal webhook URL as:

`POST https://<your-public-domain>/api/paypal/webhook`

Subscribe the PayPal REST app to these events:

| Event | Foodify behavior |
|---|---|
| `CHECKOUT.ORDER.APPROVED` | Verify the signature, then capture server-side. This handles a buyer who closed the browser before reaching the return URL. |
| `PAYMENT.CAPTURE.PENDING` | Acknowledge the event but keep the order pending. Do not fulfill it. |
| `PAYMENT.CAPTURE.COMPLETED` | Verify signature, transaction, amount, and currency; settle once. |
| `PAYMENT.CAPTURE.DENIED` | Mark a non-completed order failed and release its checkout fingerprint. |
| `CHECKOUT.PAYMENT-APPROVAL.REVERSED` | Mark a non-completed order cancelled and release its checkout fingerprint. |

The webhook ID from the PayPal Developer Dashboard must be configured as `PAYPAL_WEBHOOK_ID`. Webhook verification failures return a forbidden response for invalid signatures; a PayPal verification API outage throws so the endpoint returns 5xx and PayPal can retry. Database/settlement failures also bubble up rather than being acknowledged as success.

PayPal's current Orders API order definition documents a default six-hour period for the API caller to redirect the payer and a further six hours for buyer approval. Foodify therefore defaults its local reservation window to 720 minutes. PayPal account managers can extend the first window; set the local value to cover the actual merchant-account window if it differs. Sources: [PayPal Orders v2 order definition](https://developer.paypal.com/sdk/orders/v2/definitions/order/) and [PayPal checkout webhook subscription guide](https://developer.paypal.com/payment-methods/webhooks/).

## Required `.env` settings

```dotenv
PAYPAL_TIMEOUT=20
PAYPAL_CONNECT_TIMEOUT=5
PAYPAL_MAX_RETRIES=2
PAYPAL_ORDER_EXPIRATION_MINUTES=720
PAYPAL_WEBHOOK_ID=your_webhook_id
```

Keep the existing PayPal credentials and `PAYPAL_EGP_PER_USD` rate. The package's retry middleware retries mutating requests only when an idempotency key is supplied; Foodify uses deterministic keys for order creation and capture.

After updating `.env`, run:

```powershell
php artisan optimize:clear
php artisan test --filter=DiscountPaypalFlowTest
```

A full payment test should also be completed against PayPal Sandbox. Automated tests do not prove the live PayPal account's webhook subscriptions, account-specific expiration policy, or merchant currency conversion rate.
