# AGENTS.md

Laravel 12 app (PHP ^8.2) served via XAMPP on Windows — a monochrome (hitam-putih) e-commerce storefront for running gear ("DivisiHariMinggu"), paid via Midtrans Snap.

## Environment

- `php` on PATH is XAMPP's PHP 8.2.3; Composer 2.8.9, Node 24, npm 9 are available.
- Site lives at `D:\xampp\htdocs\divisihariminggu`, so Apache serves it at `http://localhost/divisihariminggu/public` (XAMPP must be running).
- Commands run through the XAMPP shell; prefer `php artisan ...` over global tools.

## Database

- `.env` points to **MySQL** (`DB_DATABASE=divishariminggu`, 127.0.0.1:3306, root, empty password) — this differs from `.env.example`, which uses sqlite.
- Sessions, cache, and queue all use the `database` driver, so migrations are required for the app to run.
- Tests are unaffected: `phpunit.xml` overrides to sqlite `:memory:`.
- Seed with `php artisan db:seed` (runs `SizeSeeder` + `ProductSeeder` + `SettingSeeder`). **`SettingSeeder` seeds admin credentials and Midtrans keys into the DB — run it or the admin login has no usable credentials.** DB was migrated and seeded already.

## Commands

- `composer test` — `php artisan config:clear && php artisan test` (run this to verify; it works without MySQL).
- `composer setup` — fresh-install bootstrap: install deps, copy `.env`, generate key, migrate, `npm install`, `npm run build`.
- `composer dev` — runs `php artisan serve`, queue listener, pail logs, and vite concurrently (needs DB + migrations first).
- `npm run dev` / `npm run build` — Vite dev server / production build. Assets are referenced via `@vite` in Blade.
- `vendor/bin/pint` — code style fixer (no npm lint script).

## App structure

- **No auth** (no Breeze/Jetstream) — public storefront, session-based cart (`App\Services\Cart`, key `cart.items`).
- Models: `Product`, `Category`, `Size`, `Order`, `OrderItem`, `Setting`. Prices are **integer Rupiah** (`price` column), formatted with `number_format($n, 0, ',', '.')`.
- Products are exposed via `slug` (route-model binding, `Product::getRouteKeyName()` — applies to admin `{product}` routes too). Inactive products → 404. Stock is capped at add/update time and **decremented on payment** (Midtrans webhook or admin manually marking paid).
- **Sizes**: many-to-many via `product_size` pivot (`Product::sizes()` ↔ `Size`), with per-size **stock in the pivot** (`withPivot('stock')`). Admin CRUD at `/admin/sizes`; product form uses checkboxes **plus per-size stock inputs** (`size_stock[$sizeId]`). `products.stock` is the **sum** of pivot stock — kept in sync in `Admin\ProductController::syncSizes()` and `Product::decreaseStock()` (PHP-side decrement floored at 0; portable across MySQL/SQLite — avoid `GREATEST`, sqlite can't run it). Cart lines are keyed by `product.id:size` in the session (`cart.items` value = `['product_id', 'size', 'size_id', 'quantity']`), so the same product in different sizes stays as separate lines; quantities are capped per-size via `Cart::maxFor()` → `Product::stockForSizeName()`. `order_items` snapshots both `size` (name) and `size_id` at checkout (size name also appended to Midtrans `item_details`). Seeded sizes: XS–XXL + Free Size; `ProductSeeder` distributes `products.stock` across sizes (`intdiv` + remainder to first size).
- **Product images**: legacy single `products.image` column plus new `product_images` table (`product_id`, `path`, `sort_order`) via `Product::images()` (HasMany, ordered by `sort_order`). Files go on the **`products` local disk** (`config/filesystems.php` → `public_path('uploads/products')`, URL `/uploads/products`). `Product::coverImageUrl()` returns the first `product_images` row or falls back to the legacy `image`. Admin uploads are multi-photo (first = cover), single `photo` on create, `delete_photos[$id]` checkboxes on edit (deletes the disk file too).
- Order lifecycle: `pending` → `paid`/`expired`/`failed` (constants on `App\Models\Order`).
- Frontend: Tailwind **v4** via `@tailwindcss/vite` (no `tailwind.config.js`; theme is CSS-first in `resources/css/app.css`). Monochrome palette = `neutral` scale + black/white, but **product images keep their color** (no `grayscale` filter — brand is monochrome, photos are not). Newest products appear first (`latest('id')`) on both storefront and admin lists. Home page has a "Produk Baru" section (latest 8 active, hidden when filtering) above "Semua Produk". Product show page has a thumbnail gallery (first `product_images` = cover) and size chips showing per-size stock; size-aware JS caps the quantity input and disables add-to-cart at 0 stock. A shared Blade component `x-order-status` renders status badges (used by admin views).

## Admin (`/admin`)

- **No Laravel auth** — admin is a session flag (`admin_logged_in`) set by `AdminAuthController`, guarded by the `admin` alias middleware (`App\Http\Middleware\EnsureAdmin`) registered in `bootstrap/app.php`.
- Credentials come from the `settings` table (`admin.username`, `admin.password` — bcrypt). Default seeded: `admin` / `admin123`. Change them at `/admin/settings`.
- Pages: dashboard (revenue, pending orders, low stock, 7-day sales chart, top products), product CRUD (size checkboxes + per-size stock, multi-photo upload), category CRUD, **size CRUD (`/admin/sizes`)**, order list/detail (with manual status change that decrements stock on `paid`), settings.

## Midtrans

- Keys are **stored in the DB `settings` table** (`midtrans.server_key`, `midtrans.client_key`, `midtrans.is_production`), editable at `/admin/settings` — do NOT edit `.env` for these. `App\Services\MidtransService` reads DB first, falling back to `config/services.php` when a key is unset.
- `App\Services\MidtransService` calls the Snap API with the server key as Basic auth, verifies webhook signatures (`sha512(order_id.status_code.gross_amount.server_key)`).
- Webhook endpoint `POST /payment/notification` is **CSRF-excluded** in `bootstrap/app.php` — do not move it. It accepts `settlement`/`capture+accept` → paid, `expire` → expired, `deny`/`cancel` → failed.
- To test locally without keys, feature tests use `Http::fake`; the signature check needs the same server key in config/settings that was used to sign.
