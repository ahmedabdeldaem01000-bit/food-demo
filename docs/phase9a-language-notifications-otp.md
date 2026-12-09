# Foodify Phase 9A - Navigation, Arabic/English and Notifications

## Delivered

- The notifications link and unread count are inside the hamburger menu.
- The hamburger menu supports keyboard Escape, outside-click close, and focus restoration.
- Arabic/English selection is available on desktop and inside the mobile menu.
- Locale selection is session-persistent and survives navigation and logout.
- The document switches between `lang="en" dir="ltr"` and `lang="ar" dir="rtl"`.
- OTP and other email/password/numeric inputs remain left-to-right for reliable data entry.
- Translations cover navigation, home hero and sections, catalog, product actions, cart, orders, profile, notifications, authentication, payment outcome pages, validation and JavaScript feedback. Product names, category names, discount names/descriptions and other database-managed text remain exactly as authored in the database.
- Order creation and order status changes create in-app notifications in the project's existing custom `notifications` table. Firebase push is preserved as best-effort and cannot fail the order save.
- The API notifications endpoint reads the same custom notification store and returns user-scoped paginated data with read-state metadata.
- Existing product and discount notification fan-out are categorized and remain intact.
- The migration adds a `type` column with `general` as its default, preserving existing notification rows.

## OTP queue priority

OTP mail uses a dedicated `otp` queue and its own worker process. Product/discount notification jobs and mail use `notifications`; the second worker also processes `default` jobs. This prevents a long notification fan-out job from blocking OTP delivery in the same worker.

Development: `composer dev` starts both workers separately.

Production should run these as separate long-running processes:

```bash
php artisan queue:work database --queue=otp --tries=3 --timeout=60
php artisan queue:work database --queue=notifications,default --tries=3 --timeout=60
```

A `sync` queue connection has no queue priority; use the database/Redis queue connection for asynchronous delivery.

## Apply and verify

```powershell
git apply --check .\Foodify-Phase9A.patch
git apply .\Foodify-Phase9A.patch
php artisan migrate
php artisan optimize:clear
php artisan test
php artisan queue:restart
npm run build
```

Use `migrate`, never `migrate:fresh`.
