# Phase 1: architecture, database, and image performance

## Scope completed

- Split catalog read queries (`ProductQueryService`) from product write workflows (`ProductService`).
- Moved storefront home-page queries into `Services/Storefront` and image lifecycle code into `Services/Media`.
- Moved the header counters from the wildcard Blade composer to a composer attached only to `web.layout.header`.
- Added `CartService` so cart additions and quantity increments share one workflow. The unique `(user_id, product_id)` constraint is backed by a duplicate-safe insert path.
- Corrected the home-page best-seller query to aggregate quantities from completed orders, matching the status policy already used by admin sales reports.
- Paginated category product listings at 12 products per page.
- Added database indexes for catalog sorting/filtering, order reporting, order-item joins, payment lookup, and per-user notifications.
- Added an additive migration that consolidates duplicate cart rows before creating the unique cart constraint.
- Added server-side image validation and limits, plus Filament pre-upload image resizing.
- Re-encoded existing JPEG and PNG assets without renaming paths or changing their formats.
- Corrected the README framework version to match `composer.lock`.

## Image results

The scan covered 57 image files in `public` and `storage/app/public`.

| Metric | Before | After |
| --- | ---: | ---: |
| Combined image size | 48,625,259 bytes (46.37 MiB) | 5,329,119 bytes (5.08 MiB) |
| Space saved |  | 43,296,140 bytes |
| Reduction |  | 89.04% |

Existing file names, relative paths, and formats were kept so product and category references do not need to be rewritten. Two small private JPEG uploads (480 x 320, about 38 KB each) were left unchanged because their size is already low. JPEG metadata was stripped, images were resized to a maximum dimension of 1600 pixels, and JPEG quality was set to 82. PNG files were resized where appropriate and recompressed. Files were replaced only when the optimized output was smaller.

## New image upload policy

- Product images: JPEG, PNG, or WebP; maximum 5 MB; maximum 1600 x 1600 pixels.
- Category images: JPEG, PNG, or WebP; maximum 3 MB; maximum 1200 x 1200 pixels.
- Filament resizes images in the browser before transfer.
- `PublicImageStorage` applies server-side optimization with GD when GD is installed and the public disk is local. Otherwise it safely retains the stored original.
- The application should have PHP GD enabled in the PHP runtime serving Laravel to ensure server-side optimization is active for API uploads.

## Database changes

Migration: `2026_12_02_000000_add_storefront_performance_indexes.php`

- Consolidates duplicate cart rows by summing quantities and retaining the lowest ID.
- Adds a unique index on `carts(user_id, product_id)`.
- Adds indexes for product newest/category/review queries, category sorting, order date/user/status/discount reporting, order-item joins, payment lookups, and notification ownership/date queries.

Indexes were selected from inspected query paths. They still need `EXPLAIN` verification against the target database; no database benchmark is claimed from this source archive.

## Caching decision

No application cache was added in this phase. Home-page product lists, cart contents, favorites, notifications, and payment/order data change through different workflows. Adding cached results before defining invalidation on every write would risk stale prices, counts, favorites, and sales rankings. The first pass removes unnecessary global queries and adds query-path indexes; caching should follow query profiling with explicit cache keys and invalidation rules.

## Validation and environment notes

- PHP syntax checks passed for the application, migration, and feature-test PHP files.
- All 57 optimized image files passed ImageMagick identify validation.
- The source archive does not include `vendor` or `node_modules`, and the inspection runtime has no PDO database driver. PHPUnit, Artisan migrations, and the Vite build could therefore not be executed here.
- Before using the project locally, install Composer/NPM dependencies, configure `.env`, run migrations, create the public storage link, and run the test/build commands listed below.

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan test --filter=StorefrontCatalogQueryTest
npm run build
```

On an existing installation, back up the database before migrating. The new migration consolidates duplicate cart rows, so quantities for duplicate rows are added together rather than discarded.
