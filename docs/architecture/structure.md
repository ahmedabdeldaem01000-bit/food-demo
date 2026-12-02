# Foodify application architecture

## Current stack

- Laravel 12, PHP 8.2+
- Blade storefront with Tailwind CSS 4 and Vite
- Filament 5 for administration
- Eloquent with the configured Laravel database connection
- Laravel filesystem public disk for product and category images

## Request flow

```text
Route
  -> HTTP Controller
      -> Form Request (input validation)
      -> focused application Service (business workflow / query composition)
          -> Eloquent Model / Query Builder
          -> filesystem or external integration
      -> Blade view / JSON response
```

## Folder responsibilities

| Location | Responsibility |
| --- | --- |
| `app/Http/Controllers` | Translate HTTP requests into application calls and responses. Keep business rules out. |
| `app/Http/Requests` | Validate and authorize incoming input. |
| `app/Models` | Eloquent attributes, casts, scopes, and relationships. |
| `app/Services/Catalog` | Product write workflows and read queries for the product catalog. |
| `app/Services/Cart` | Cart quantity changes and protection against duplicate user/product rows. |
| `app/Services/Storefront` | Storefront page query composition. |
| `app/Services/Media` | Shared image storage and image lifecycle operations. |
| `app/Services/Payment` | Payment-provider workflows. |
| `app/Services/Admin` | Admin reporting and dashboard query composition. |
| `app/Services` | Existing application services. New domain-specific services should live in a focused subfolder rather than growing this root. |
| `app/Observers` | Model lifecycle side-effects only. |
| `app/View/Composers` | Data needed by a specific Blade view, not every rendered view. |
| `app/Filament` | Admin resources, forms, tables, pages, and widgets. |
| `database/migrations` | Forward-only schema changes, including indexes that match real query patterns. |
| `resources/views` | Presentation only. Queries and business rules do not belong in Blade templates. |

## Implementation rules

1. Keep each controller action focused on HTTP orchestration. Validate with Form Requests and delegate reusable workflows to a service.
2. Give each service one reason to change. Do not add a service, repository, DTO, or interface for a one-line operation without a real reuse or testing benefit.
3. Eager-load relationships used by a view. Paginate potentially unbounded storefront collections.
4. Add database indexes only for demonstrated filters, joins, and sort orders. Verify them with `EXPLAIN` against the actual database before claiming a measured improvement.
5. Avoid caching user-specific or rapidly changing data until a useful cache key and invalidation rule are defined.
6. Store customer-uploaded product and category images on the `public` disk. Keep stable relative paths in the database; do not store full host URLs.
7. Keep image dimensions and upload limits in `config/media.php`. Filament resizes before transfer; the server-side optimizer uses GD when it is available and safely leaves the original file untouched when it is not.
8. Make schema changes additive. Any data cleanup in a migration must preserve the existing business data.
9. Keep the existing application structure working while migrating legacy services incrementally. Do not move every file just to make the tree look different.

## Phase 1 boundaries

This phase establishes catalog, cart, media, and view-composer boundaries; reduces existing image payloads; constrains new image uploads; removes the global view-composer queries; fixes the best-selling query; paginates category products; and adds indexes for current query paths. UI redesign, OTP, AJAX interactions, password-reset UX, and product-detail recommendations remain later phases.
