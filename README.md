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

## Features

**Storefront**
- Editorial home hero, shop-by-category, featured products
- Nav: New In, Collections, Dresses, Tailoring, Knitwear, Outerwear, Accessories
- PLP / PDP with color swatches, sizes, ADD TO BAG
- Cart, promo codes, COD checkout with Egyptian address fields
- AR/EN locale switcher with RTL
- Account register/login + order history
- SEO meta titles/descriptions and slugs

**Admin (Filament)**
- Products (variants, inventory, media)
- Categories & collections
- Orders + status workflow (`pending → confirmed → shipped → delivered / cancelled`)
- Customers
- Shipping zones/fees (Egypt)
- Promo codes
- Homepage / content blocks
- Store settings (locale, currency, COD)

## Brand

Quiet Luxury palette: Soft Ivory `#E9E2D7`, Deep Espresso `#302A24`, Warm Taupe `#B9AA96`, Muted Olive `#77776B`, Antique Champagne `#B6A18A`.  
Brand assets live in `public/brand/`.

## Dev notes

```bash
npm run dev          # Vite HMR
php artisan serve    # app server
php artisan migrate:fresh --seed
```
