# Foodify Performance and Bilingual Catalog Update

## What changed

### Image delivery

- Added responsive local WebP variants under `public/images/` for the existing product and category photos. The source JPG/PNG files remain untouched as fallbacks.
- The resolver now emits the actual available image widths in `srcset`, selects a suitable local WebP variant, and creates responsive CDN URLs for Unsplash and Wikimedia Commons photos.
- Unsplash images request WebP at quality 76 in 480px, 960px, and 1440px variants. The Wikimedia Commons Koshari photo uses thumbnail widths of 480px, 960px, and 1280px.
- Storefront cards, category tiles, product detail, cart, order history, and the auth-side image use responsive sources, lazy loading, and asynchronous decoding where appropriate.
- The first homepage hero image is preloaded with its responsive source set. Other hero slides remain lazy-loaded.
- Upload dimensions are capped at 1200px for products and 960px for categories. Existing visual animation CSS and JavaScript were not changed.

Measured examples from the source ZIP:

| Photo | Original | Generated WebP | Reduction |
|---|---:|---:|---:|
| Product image 8 at 960px | 417.0 KiB | 63.0 KiB | 84.9% |
| Product image 9 at 960px | 421.6 KiB | 156.8 KiB | 62.8% |
| Product image 10 at 960px | 181.0 KiB | 53.1 KiB | 70.7% |

The browser downloads the best matching `srcset` candidate, not every WebP variant. The full assets ZIP contains all variants so the browser can pick an appropriate size for the device and layout.

### Page and query performance

- Added a 45-second cache for the guest homepage response, keyed by locale.
- Authenticated homepage requests bypass the shared cache because favorite state can vary per user.
- Test-environment requests bypass the cache to keep feature tests isolated.
- Added the Arabic category name to the category query projection and Arabic product name to the order-history eager load, keeping the selected columns narrow.

### Arabic and English catalog

Migration `2026_12_09_010000_add_arabic_catalog_fields.php` adds:

- `categories.name_ar`
- `products.name_ar`
- `products.description_ar`
- `products.ingredients_ar`

The Product and Category models expose locale-aware `display_*` accessors with English fallbacks. The public product, category, cart, and order views use those accessors.

The catalog seeders create/update six named categories and eleven real dishes with English and Arabic names, descriptions, and ingredients. The product seeder suppresses model events while seeding so the ProductObserver does not send customer notifications or emails for every demo product. It assigns product codes itself while events are suppressed.

The seeders are repeatable. They update the matching catalog rows and do not truncate or delete existing products, categories, orders, carts, favorites, or payments. Existing unrelated demo records are intentionally preserved.

## Image credits and source pages

The Unsplash source pages below identify the matching dish and state that the photo is free to use under the Unsplash License:

- Margherita pizza — Blake Wisz: https://unsplash.com/photos/pizza-with-green-leaves-on-white-ceramic-plate-pPA-_q5v1a8
- Cheeseburger — Brian Kairuz: https://unsplash.com/photos/a-cheeseburger-and-fries-are-ready-to-be-eaten-kfWLlULPOgQ
- Beef shawarma — Alexander Mils: https://unsplash.com/photos/beef-shawarma-SNLfVYmL8os
- Chicken biryani — Steve Tsang: https://unsplash.com/photos/food-photography-of-bowl-of-chicken-biryani-OterGMpkdsM
- Grilled chicken platter — Zayed Ahmed Zadu: https://unsplash.com/photos/grilled-chicken-flatbread-and-vegetables-served-on-a-white-plate-qwFzfojNYpA
- Chicken Alfredo pasta — Sanket Deorukhkar: https://unsplash.com/photos/pasta-dish-with-utensils-on-a-white-surface-0V4pzo0OcI0
- Greek salad — William Wallace: https://unsplash.com/photos/greek-salad-with-feta-cheese-tomatoes-and-onions-Dk4RNTHXlAA
- Falafel and hummus — Gurpreet Singh: https://unsplash.com/photos/falafel-with-hummus-salad-pickles-and-bread-8GL78h6Y6RU
- Tiramisu — Mediha Ekici: https://unsplash.com/photos/a-delicious-tiramisu-dessert-in-a-glass-dish-v5m_Dm7BQ_c

Egyptian Koshari photo:

- Author: Dina Said
- Source: https://commons.wikimedia.org/wiki/File:Egyptian_food_Koshary.jpg
- License: Creative Commons Attribution-ShareAlike 4.0 International (CC BY-SA 4.0)
- The seeder points to a Wikimedia thumbnail URL; it does not copy or modify the original file into this repository.

Berry pancakes use the existing local `public/images/products/image11.jpg` photo.

## Apply on Windows PowerShell

Run commands from the project root.

1. Apply the source patch:

```powershell
git apply --check --ignore-space-change .\Foodify-Performance-Catalog-Optimization.patch
git apply --ignore-space-change .\Foodify-Performance-Catalog-Optimization.patch
```

2. Extract `Foodify-Performance-Assets.zip` into the project root, keeping the `public\images\optimized\...` folder structure.

3. Run the migration and the two catalog seeders:

```powershell
php artisan migrate
php artisan db:seed --class=CategoriesSeeder
php artisan db:seed --class=ProductSeeder
```

Do not use `migrate:fresh` for this update. It would erase existing application data.

4. Clear Laravel's cached state and rebuild production assets:

```powershell
php artisan optimize:clear
npm run build
```

Do not run `npm run dev` at the same time when testing the Cloudflare URL; use the built assets.

5. Run tests:

```powershell
php artisan test
```

The new focused test is `tests/Feature/BilingualCatalogAndResponsiveImagesTest.php`.

## Operational notes

- Keep the existing `CACHE_STORE=file` setting for local testing; Redis is not required for the homepage cache.
- The new seeded dish photos are served from their image CDNs, so browsers need internet access to fetch them. Local existing catalog images are served from the WebP files bundled in the assets ZIP.
- Guest homepage data can be up to 45 seconds old after a catalog update. Authenticated users do not use this shared cache.
- Before deployment, configure the application for production (`APP_ENV=production`, `APP_DEBUG=false`) and run `php artisan optimize` only after the production `.env` values are final.
