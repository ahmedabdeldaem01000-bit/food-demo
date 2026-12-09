# Phase 4 — Integration & Bug Fixing

## Scope

This phase targets the existing Blade/Web storefront. `routes/api.php` and its API contracts were not changed. Payment gateway internals remain in Phase 5; this phase only keeps the existing checkout handoff behavior intact.

## Implemented in this delivery

### Cart responsibilities

- `CartService` owns cart row operations: listing a customer's items, adding/incrementing, increasing an existing row, decreasing, and removing.
- `CartSummaryService` owns cart subtotal, discount quote, delivery fee, order total, and the JSON snapshot returned after cart mutations.
- `CartController` now translates HTTP requests into service calls and builds HTTP responses. It no longer contains direct cart queries or price aggregation.
- `DiscountController` reuses `CartSummaryService` to obtain the cart subtotal instead of repeating the same calculation.
- The increase operation only increments an existing cart row. It no longer inserts a new row when the row was removed before the request completed.
- Cart AJAX responses include the updated item count and discount state. The browser updates the cart count in the header and cart summary.
- Repeated submission of the same asynchronous form is blocked while its request is in progress.

### Catalog, favorites, and product details

- Category pagination query construction moved into `ProductQueryService`.
- Favorite pagination moved into `FavoriteService`; the web controller is responsible only for selecting the full page or its AJAX partial.
- Category and favorite pagination now use deterministic tie-breakers, preventing records with equal timestamps from moving unpredictably between pages.
- Related products are excluded from the recommended-products query, so the same dish is not rendered in both sections.
- The pagination JavaScript now shares one fragment-replacement function and prevents duplicate concurrent pagination requests.
- Removed an incomplete `text-` utility class from the product-card Add to Cart button.

### Regression tests added

- `tests/Feature/CartFlowTest.php`
- `tests/Feature/FavoriteFlowTest.php`
- `tests/Feature/CatalogPaginationTest.php`
- `tests/Feature/StorefrontPageFlowTest.php`
- `tests/Feature/AuthOtpFlowTest.php`

The tests cover web-route workflows for cart operations, cart ownership, minimum quantity, favorite toggling and ownership, category/favorite AJAX pagination, homepage/product-detail rendering, OTP registration, and session-protected password reset.

## SOLID / SRP decisions

- Controllers remain HTTP adapters and do not own cart calculations or catalog query construction.
- `CartService` owns cart mutations and retrieval.
- `CartSummaryService` owns cart monetary summaries.
- `ProductQueryService` owns catalog read queries and pagination.
- `FavoriteService` owns favorite retrieval and mutation.
- API controllers and API routes were left unchanged.
- No catch-all storefront service or additional third-party dependency was introduced.

## Validation performed

- PHP syntax check: 195 files passed.
- JavaScript syntax check: 6 files passed with `node --check`.
- Automated PHPUnit tests were added but could not be executed in this workspace: `vendor/` is not present, Composer is not installed, and PHP has no PDO database drivers enabled.
- Vite production build could not be executed: `node_modules/` is not present and `npm ci` did not finish within the available execution window.

A passing syntax check does not prove runtime behavior. Run the tests and production build in the project's PHP/Node environment before accepting this phase as complete.

## Local verification commands

```bash
composer install
npm ci

php artisan optimize:clear
php artisan test
npm run build
```

The test suite is configured to use SQLite in memory. Ensure the local PHP installation enables `pdo_sqlite` before running PHPUnit.

## Security note for the source archive

The supplied archive included `.env` and `.git`. They were intentionally excluded from this delivery. Keep secrets in the local environment and distribute `.env.example` only. Rotate any credentials that were live and exposed in the uploaded archive.

## Remaining Phase 4 work

- Execute PHPUnit and Vite build in a fully provisioned environment.
- Verify AJAX behavior in a real browser, including browser Back/Forward and mobile viewport behavior.
- Resolve any runtime failures found by those executions.
- Complete end-to-end regression for the checkout handoff without changing gateway internals.
