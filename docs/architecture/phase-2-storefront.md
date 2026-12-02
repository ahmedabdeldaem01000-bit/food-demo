# Foodify Phase 2: Storefront, UX, and Authentication

## Design direction

The storefront uses a warm editorial food identity rather than a generic dashboard/card template:

- Cream surfaces, olive green as the primary action color, and a darker tomato accent.
- Georgia for display headings and the existing system sans-serif stack for interface text.
- Asymmetric homepage hero, varied section spacing, compact category tiles, and food-first product cards.
- Motion is restrained to image reveal, hover lift, and short transitions. `prefers-reduced-motion` disables non-essential motion.
- Layout breakpoints are defined around 600px, 800px, and 1100px, with a 320px minimum viewport and a 360px target for manual QA.

Design tokens live in `resources/css/app.css`. Tailwind CSS 4 remains the utility layer through `@import "tailwindcss"` and `@theme`; reusable storefront-specific patterns use named component classes instead of repeating long utility strings in each Blade view.

## Storefront structure

| Responsibility | Location |
| --- | --- |
| Homepage queries | `app/Services/Storefront/HomeService.php` |
| Product/category queries | `app/Services/Catalog/ProductQueryService.php` |
| Product recommendations | `app/Services/Storefront/ProductDetailService.php` |
| Favorite operations | `app/Services/Favorites/FavoriteService.php` |
| Profile updates | `app/Services/Profile/ProfileService.php` |
| Order history | `app/Services/Orders/OrderHistoryService.php` |
| Image URL normalization | `app/Support/Media/ImageUrlResolver.php` |
| Shared product card | `resources/views/components/product-card.blade.php` |
| Storefront interactions | `resources/js/storefront.js` |
| OTP input behavior | `resources/js/otp-input.js` |

The home page contains available coupons, categories, completed-order best sellers, and recently added products. Best sellers are calculated from `order_items.quantity` for completed orders only. If there are no completed sales, the section remains hidden rather than assigning a misleading label to arbitrary products.

Product detail pages display ingredients and product facts when available, then separate recommendations into same-category items and best-selling items (with rating-based fallback). The existing `products.review` field is used for the fallback because that is the rating field present in this schema.

Coupons are shown as cart-level offers. The current schema has no product-to-discount pivot, so the storefront does not pretend that a coupon is a product-specific discount.

## AJAX behavior

The shared `resources/js/storefront.js` listener handles:

- Add to cart and quantity changes.
- Remove from cart.
- Favorite toggles and removal from the saved-dishes result list.
- Checkout forwarding to the PayPal approval URL returned by the server.
- Category and saved-dish pagination by replacing only the result fragment and updating browser history.

The server still owns price, discount, cart, and order calculations. AJAX requests submit the existing CSRF token and expect JSON. Validation and business-rule failures return non-2xx responses with a message; the browser displays that message rather than assuming success.

## OTP and password reset

OTP records are separated by the `purpose` value (`registration` or `password_reset`). Codes are hashed in the database, expire after ten minutes, and are single-use. Five failed guesses expire the OTP. Registration and password-reset verification run inside database transactions, and row locks protect an OTP from being consumed twice on databases that support row-level locking.

The web password-reset flow stores the verified user ID in the server-side session. It does not accept a user ID from a hidden input or request payload. The verified reset session expires after ten minutes. API password reset uses a random, one-time token stored in the configured cache; the raw token is only returned to the API client after OTP verification.

Relevant web routes:

- `GET /forget-password`
- `POST /otp-forget-password`
- `GET /otp-reset-password`
- `POST /update-password`
- `GET /new-password`
- `POST /update-new-password`
- `POST /password/otp/resend`

OTP send, verify, resend, login, and password-reset endpoints have request throttling. The API's `/send-otp`, `/verify-otp`, `/forgot-password`, `/verify-reset-otp`, and `/reset-password` endpoints are throttled as well.

## Database changes

- `2026_12_02_010000_harden_otp_purpose_and_storage.php` adds OTP purpose separation, nullable password storage for reset-purpose OTP records, duplicate cleanup, and lookup uniqueness/indexes.
- `2026_12_02_020000_add_otp_attempt_limits.php` adds the failed-attempt counter.
- The phase-one storefront migration adds targeted indexes and a unique `(user_id, product_id)` cart constraint after merging duplicate rows.

Back up the database before running the new migrations. Run them on the same database engine/version used by the application; this workspace did not contain the configured database service, so migration execution could not be validated here.

## Verification status and outstanding boundary

- PHP syntax: all application, route, migration, and test PHP files are linted before delivery.
- JavaScript syntax: `node --check` is run for storefront and OTP scripts.
- PHPUnit and Vite production build require the project's `vendor/` and `node_modules/` directories. They are not included in this source workspace, so those full commands must be run after dependency installation in the developer environment.
- The existing PayPal integration still has a known currency/delivery policy mismatch: the storefront presents EGP and a delivery fee, while the PayPal service stores the numeric amount as USD and currently does not include the displayed delivery fee. Phase 2 makes checkout asynchronous but does not invent an exchange-rate or shipping policy. Resolve this before enabling live payments.
