# Foodify Reverb removal and AJAX location polling

This patch is intended to be applied **after** `Foodify-Performance-Catalog-Optimization.patch`.

## Changes

- Removes Laravel Reverb, Laravel Echo, Pusher JS, the Reverb service provider/configuration, channel routes, and broadcast event.
- Stores the authenticated order owner's latest location in `order_tracking_locations`.
- Adds an authenticated JSON polling endpoint. A user can only update or read the location belonging to their own order.
- The browser polls every five seconds while the page is visible. Location updates are submitted at most every 15 seconds unless the device has moved at least 20 metres.
- The page pauses polling when hidden and clears its location watcher on page exit.
- Splits Swiper and OTP code into dynamic chunks so pages that do not use those features do not load them.
- Existing image, catalog, cache and animation changes from the first patch are retained. No animation styles are removed or shortened.

## Apply and update dependency lock files

From the project root in PowerShell:

```powershell
git apply --check --ignore-space-change --binary .\Foodify-Reverb-Removal-AJAX-Tracking.patch
git apply --ignore-space-change --binary .\Foodify-Reverb-Removal-AJAX-Tracking.patch
```

The patch edits `composer.json` and `package.json`. Regenerate the lock files and install the updated dependencies:

```powershell
composer remove --unused --no-install
composer install
npm install
```

Then update the local `.env` file. Remove all `REVERB_*` and `VITE_REVERB_*` lines and set:

```dotenv
BROADCAST_CONNECTION=null
```

The `.env.example` is already updated by the patch. The `.env` file is intentionally not modified by Git patches.

Run the migration and checks:

```powershell
php artisan migrate
php artisan optimize:clear
npm run build
php artisan test
```

Do not run `migrate:fresh`.

The AJAX tracker uses the application's existing database and hosting resources. It does not require a separate WebSocket service or a paid provider. Polling frequency is five seconds while the tracking page is open and visible.
