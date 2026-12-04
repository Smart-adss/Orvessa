# ORVESSA

Quiet luxury contemporary womenswear storefront for Egypt — Laravel + Filament + Tailwind.

- **Market:** Egypt only
- **Currency:** EGP
- **Languages:** English + Arabic (RTL)
- **Payment (v1):** Cash on Delivery
- **Shipping (v1):** Local Egypt zones

## Requirements

- PHP 8.3+
- Composer
- Node.js 20+
- SQLite (default) or MySQL

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# SQLite (default)
touch database/database.sqlite

# Or configure MySQL in .env:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=orvessa
# DB_USERNAME=root
# DB_PASSWORD=

php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Storefront: [http://localhost:8000](http://localhost:8000)  
Admin: [http://localhost:8000/admin](http://localhost:8000/admin)

## Seeded accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@orvessa.com` | `password` |
| Customer | `customer@orvessa.com` | `password` |

Demo promo: `ORVESSA10` (10% off, min 1500 EGP)

## Media uploads (admin is source of truth)

1. Run `php artisan storage:link` so `/storage/...` URLs work.
2. In Filament admin, upload images on:
   - **Products** → Gallery repeater (multi-image, reorder, primary) + optional variant swatch images
   - **Categories** / **Collections** → Cover image
   - **Homepage / Content** → Hero & content block images (`home_hero` key)
3. Files are stored on the `public` disk under `storage/app/public/{products,categories,collections,content,variants}`.
4. Storefront reads those paths via `Media::url()` / model `imageUrl()` helpers — not hard-coded assets.
5. Seed data includes placeholder SVGs and a brand-board hero copy under `content/home-hero.jpg` so the shop works before you replace media.

## Mail

Order confirmation emails use the `log` mailer by default (see `.env` `MAIL_MAILER=log`). Messages are written to `storage/logs/laravel.log`. Configure SMTP when ready.

## Features

**Storefront**
- Editorial full-bleed hero (admin-managed), shop-by-category, featured products
- PLP filters (size, color, price) + sort; search
- PDP swatches/sizes, wishlist, related products
- Cart, promo codes, COD checkout with Egyptian addresses + shipping zones
- AR/EN locale switcher with RTL
- Account, profile, saved addresses, order history
- Static pages: About, Contact, Shipping & Returns, Privacy
- Newsletter signup, branded 404

**Admin (Filament)**
- Dashboard stats (orders today, revenue, pending, low stock)
- Products (media + variants + inventory), categories, collections
- Orders with confirm / ship / deliver / cancel actions
- Customers, shipping zones, promo codes
- Homepage/content blocks, static pages, newsletter subscribers
- Store settings (locale, currency, COD)

## Brand

Quiet Luxury palette: Soft Ivory `#E9E2D7`, Deep Espresso `#302A24`, Warm Taupe `#B9AA96`, Muted Olive `#77776B`, Antique Champagne `#B6A18A`.  
Logo assets: `public/brand/`.

## Dev notes

```bash
npm run dev
php artisan serve
php artisan migrate:fresh --seed
```
