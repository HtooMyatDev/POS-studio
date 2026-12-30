# POS Studio

![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white)
![Vite 8](https://img.shields.io/badge/Vite-8.x-646CFF?logo=vite&logoColor=white)
![Cloudflare R2](https://img.shields.io/badge/Cloudflare_R2-Storage-F38020?logo=cloudflare&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?logo=docker&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-emerald)

A modern **Point of Sale (POS) & Online Storefront** built with **Laravel 13**, **Tailwind CSS 4**, **Alpine.js**, and **Vite 8**. It features a clean, light emerald-and-white interface, custom brand favicon, persistent **Cloudflare R2** media storage, and role-based access for **Super Admins**, **Admins**, and **Customers**.

---

## Features

### Storefront (Customer)
- Modern catalog with category filter pills, keyword search, price range filter, and safe sorting
- Product detail pages with stock indicators, view counter, customer reviews, and interactive 5-star ratings
- Shopping cart with live subtotal/delivery calculations and server-side total verification
- Checkout with configurable payment accounts and payslip screenshot upload
- Order history tracking, contact/inquiry form, profile & password management

### Admin Console (Admin / Super Admin)
- KPI dashboard (Confirmed Revenue, Products, Customers, Pending Orders) + Recent Orders & Low Stock Alerts
- Full CRUD for **Categories** and **Products** (with image preview & low-stock filtering)
- **Order Board** with payslip verification, atomic stock deduction on confirmation, rejection tracking, and **Confirmed Sales** report
- Cached customer messages inbox modal in the topbar
- **Super Admin only:** Payment method management, Admin account creation & deletion (protected against deleting super admins or self), and Customer management

### Performance & UX
- Cookie-based sessions & file caching to minimize remote database round-trips on every request
- Indexed database schema across orders, payment histories, products, carts, comments, ratings, action logs, and contacts
- Apache gzip compression (`mod_deflate`) and immutable 1-year caching for hashed Vite assets
- Lightweight top emerald navigation progress bar + opt-in hover/pointerdown prefetching (`data-prefetch`) for safe read-only links
- Light-themed confirmation modals & floating toasts, copy-to-clipboard buttons (order codes, phones, payment accounts), payslip & product image lightboxes, drag-and-drop image upload zones, `/` keyboard search shortcut, active filter chips, password visibility toggles, and double-submit button protection
- Custom **POS Studio** brand favicon (`public/favicon.svg` & `public/favicon.ico`)

### Authentication, Storage & Security
- Split-screen Login & Sign Up pages with optional **Google** & **Facebook** OAuth (Laravel Socialite)
- Role-based middleware (`auth`, `guest`, `admin`, `superadmin`, `user`)
- CSRF-protected `POST` endpoints for cart, checkout, and order actions
- Ownership checks on cart items and product comments
- Unified [`App\Support\Media`](app/Support/Media.php) helper supporting **Cloudflare R2** in production and local `public/` in development
- Cross-database compatible (SQLite, PostgreSQL, MySQL 8 / MariaDB strict mode)

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13, Laravel Breeze, Laravel Socialite, SweetAlert2 (`realrashid/sweet-alert` v8), `league/flysystem-aws-s3-v3`
- **Frontend:** Vite 8, Tailwind CSS 4, Alpine.js 3, Axios
- **Storage:** Local disk (dev) or **Cloudflare R2** S3-compatible object storage (production)
- **Database:** SQLite (default for local dev), PostgreSQL, or MySQL 8+
- **Testing:** PHPUnit 12 (in-memory SQLite + faked R2 storage)
- **Deployment:** Docker (PHP 8.4 + Apache + multi-stage Vite build) & Render Blueprint (`render.yaml`)

---

## Project Structure

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/         # Dashboard, products, admin profile
│   │   │   ├── Auth/          # Breeze auth + role-based dashboard redirect
│   │   │   ├── User/          # Storefront catalog, checkout, user profile
│   │   │   └── ...            # Cart, Category, Comment, Contact, Order, Payment, Rating, Social
│   │   └── Middleware/        # AdminMiddleware, SuperAdminMiddleware, UserMiddleware
│   ├── Models/                # Eloquent models
│   └── Support/
│       └── Media.php          # Unified upload/delete/URL helper (R2 / S3 / local)
├── database/
│   ├── migrations/            # SQLite, PostgreSQL & MySQL 8 schema + performance indexes
│   └── seeders/               # Idempotent DatabaseSeeder (env-driven super admin)
├── docker/
│   └── entrypoint.sh          # Port binding, APP_KEY normalization, migrations, seed & cache warm-up
├── public/
│   ├── favicon.svg            # Custom POS Studio SVG favicon
│   └── favicon.ico            # Fallback 32x32 ICO favicon
├── resources/
│   ├── css/app.css            # Tailwind CSS 4 entry point
│   ├── js/                    # Vite, Alpine.js, progress bar & safe prefetching
│   └── views/
│       ├── admin/             # Admin Console (light emerald/white theme)
│       ├── authentication/    # Split-screen Login & Sign Up pages
│       └── user/              # Customer Storefront
├── routes/                    # web.php, auth.php, admin.php, user.php
├── tests/Feature/             # Auth, Profile & PosWorkflowTest (incl. R2 upload/delete test)
├── Dockerfile                 # Multi-stage production build (Node 22 + PHP 8.4 Apache)
└── render.yaml                # Render Blueprint for one-click deployment
```

---

## Local Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment setup
cp .env.example .env
php artisan key:generate

# 3. Database setup & seed initial Super Admin (SQLite default)
touch database/database.sqlite
php artisan migrate --seed

# 4. Build frontend assets (or run `npm run dev` for hot reload)
npm run build

# 5. Start the server
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

### Default Seeded Account
Configured in `.env` (`ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`):
- **Email:** `superuser@gmail.com`
- **Password:** `superuser@91022`
- **Role:** `superadmin`

*(Change `ADMIN_EMAIL` and `ADMIN_PASSWORD` before deploying to production.)*

---

## Running with Docker Locally

```bash
# Build the production image
docker build -t pos-studio .

# Run with SQLite (ephemeral demo)
docker run --rm -p 8080:8080 \
  -e APP_KEY="base64:$(openssl rand -base64 32)" \
  -e APP_URL="http://localhost:8080" \
  -e APP_ENV=local \
  -e DB_CONNECTION=sqlite \
  -e RUN_SEEDER=true \
  pos-studio
```

Then open http://localhost:8080.

---

## Running Tests

```bash
php artisan test
```

Tests run against an isolated in-memory SQLite database (`:memory:`) and faked R2 storage, so your local database and buckets are untouched.

---

## Environment Variables

| Variable | Default | Description |
|---|---|---|
| `APP_NAME` | `POS Studio` | Application display name |
| `APP_ENV` | `local` | Set to `production` when deployed (forces HTTPS URLs) |
| `APP_KEY` | — | Encryption key (`php artisan key:generate`; auto-normalized in Docker) |
| `APP_DEBUG` | `true` | Must be `false` in production |
| `APP_URL` | `http://localhost` | Public base URL of the app |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `pgsql`, or `mysql` |
| `DB_URL` | — | Connection URI for PostgreSQL (Neon / Supabase / Render) |
| `SESSION_DRIVER` | `cookie` | Cookie sessions avoid remote DB queries on every request |
| `SESSION_SECURE_COOKIE` | `false` | Set to `true` on HTTPS production hosts |
| `CACHE_STORE` | `file` | Local file cache for fast inbox & cart-count reads |
| `BCRYPT_ROUNDS` | `12` (`10` on Render) | Password hashing cost factor |
| `ADMIN_NAME` | `Super Admin` | Initial super admin display name |
| `ADMIN_EMAIL` | `superuser@gmail.com` | Initial super admin email (used by `DatabaseSeeder`) |
| `ADMIN_PASSWORD` | `superuser@91022` | Initial super admin password (change in production!) |
| `RUN_SEEDER` | `false` | Set to `true` in Docker to run `db:seed --force` on boot |
| `FILESYSTEM_DISK` | `local` | Set to `r2` in production for persistent Cloudflare R2 uploads |
| `AWS_ACCESS_KEY_ID` / `AWS_SECRET_ACCESS_KEY` | — | Cloudflare R2 API token credentials |
| `AWS_DEFAULT_REGION` | `auto` | Set to `auto` for Cloudflare R2 |
| `AWS_BUCKET` | — | Cloudflare R2 bucket name (e.g. `pos-studio-media`) |
| `AWS_ENDPOINT` | — | R2 S3 endpoint (`https://<account-id>.r2.cloudflarestorage.com`) |
| `AWS_URL` | — | R2 public URL (`https://pub-xxxx.r2.dev` or custom domain) |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` | Path-style endpoint for reliable SSL with `*.r2.cloudflarestorage.com` |
| `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` | — | Optional Google OAuth credentials |
| `FACEBOOK_CLIENT_ID` / `FACEBOOK_CLIENT_SECRET` | — | Optional Facebook OAuth credentials |

---

## Free Cloud Hosting & Deployment

| Option | Cost | Database | Trade-offs |
|---|---|---|---|
| **Render (Free Docker) + Neon / Supabase** *(Recommended)* | **$0** | Permanent free PostgreSQL on Neon/Supabase | Easiest setup (`render.yaml` included). Free web service sleeps after 15 min idle (~50s cold start). Avoid Render's free Postgres because it expires after 30 days. |
| **Koyeb (Free tier)** | **$0** | External PostgreSQL (Neon/Supabase) | Native Docker support; similar 512 MB RAM and cold-start limits. |
| **Fly.io** | Pay-as-you-go | External or Fly Postgres | No permanent free tier for new accounts (card required), great Laravel DX (`fly launch`). |

### Deploy on Render + Neon/Supabase (Free)

This project ships with a production [`Dockerfile`](Dockerfile), [`docker/entrypoint.sh`](docker/entrypoint.sh), and [`render.yaml`](render.yaml).

1. **Create a free PostgreSQL database** on [Neon](https://neon.tech) or [Supabase](https://supabase.com) in the region closest to your Render service, and copy the connection URI (`DB_URL`).
2. **Push this repository to GitHub.**
3. **Deploy on [Render](https://render.com):**
   - Click **New + → Blueprint** and connect your GitHub repo (`render.yaml` is detected automatically).
   - Fill in `APP_URL`, `DB_URL`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`, and the Cloudflare R2 variables below.
   - Deploy! The container automatically normalizes `APP_KEY`, runs migrations, seeds your initial super admin (idempotently), caches config/routes/views, and serves via Apache on `$PORT`.

### Cloudflare R2 Object Storage Setup (Persistent Uploads)

Free container hosts use ephemeral local disks, so **Cloudflare R2** keeps product images, payslips, and profile photos permanently (free tier: 10 GB storage, $0 egress).

1. In **Cloudflare Dashboard → R2 Object Storage**, click **Create bucket** (e.g. `pos-studio-media`, Location: Automatic, Class: Standard).
2. Open the bucket's **Settings** tab → enable **Public Development URL** (`https://pub-xxxx.r2.dev`) or connect a custom domain.
3. Go to **R2 Object Storage → Manage R2 API Tokens → Create Account API Token**:
   - **Permissions:** Object Read & Write
   - **Specify bucket(s):** Apply to specific buckets only → `pos-studio-media`
   - Copy the **Access Key ID**, **Secret Access Key**, and **S3 API Endpoint**.
4. Add these environment variables on Render:
   ```env
   FILESYSTEM_DISK=r2
   AWS_ACCESS_KEY_ID=<your R2 Access Key ID>
   AWS_SECRET_ACCESS_KEY=<your R2 Secret Access Key>
   AWS_DEFAULT_REGION=auto
   AWS_BUCKET=pos-studio-media
   AWS_ENDPOINT=https://<account-id>.r2.cloudflarestorage.com
   AWS_URL=https://pub-xxxxxxxxxxxxxxxxxxxx.r2.dev
   AWS_USE_PATH_STYLE_ENDPOINT=true
   ```
   *(The variable names use `AWS_*` because Cloudflare R2 is S3-compatible and uses Laravel's built-in `s3` Flysystem driver. Setting `AWS_ENDPOINT` routes all traffic to Cloudflare R2.)*

### Optional OAuth Callback URLs
Set your OAuth provider callback URLs to:
- `<APP_URL>/auth/google/callback`
- `<APP_URL>/auth/facebook/callback`

---

## To-Do

Planned features and enhancements ordered by priority (highest importance and lowest complexity first):

| # | Priority | Feature | Importance | Complexity |
|---|---|---|---|---|
| 1 | **P1 — Quick Wins** | Production Google & Facebook OAuth Credentials | High | Low |
| 2 | **P1 — Quick Wins** | Customer Order Detail View | High | Low |
| 3 | **P1 — Quick Wins** | Top Viewed & Best-Selling Products Widget | High | Low |
| 4 | **P1 — Quick Wins** | Public Guest Storefront Browsing | High | Low–Medium |
| 5 | **P1 — Quick Wins** | Soft Deletes & CSRF `DELETE` Forms | High | Low–Medium |
| 6 | **P2 — Growth** | Discounts & Promo Codes | High | Medium |
| 7 | **P2 — Growth** | Dashboard Revenue & Category Charts | High | Medium |
| 8 | **P2 — Growth** | CSV / Excel & PDF Export | High | Medium |
| 9 | **P2 — Growth** | Order Notifications (Email / Telegram) | High | Medium |
| 10 | **P3 — Core POS** | Inventory Stock History & Restock Audit Log | High | Medium–High |
| 11 | **P3 — Core POS** | In-Store POS Cashier Terminal (`/admin/pos`) + Printable Receipt | High | High |
| 12 | **P4 — Storefront** | Wishlist / Save for Later | Medium | Medium |
| 13 | **P4 — Storefront** | Product Variants (size, color, flavor) | Medium | High |

### Priority 1 — Quick Wins (High Importance, Low–Medium Complexity)
- [ ] **Production Google & Facebook OAuth Credentials** — configure `GOOGLE_CLIENT_ID`/`GOOGLE_CLIENT_SECRET` (`<APP_URL>/auth/google/callback`) and `FACEBOOK_CLIENT_ID`/`FACEBOOK_CLIENT_SECRET` (`<APP_URL>/auth/facebook/callback`)
- [ ] **Customer Order Detail View** — click an order in **My Orders** to inspect line items, quantities, delivery address, and payment proof status
- [ ] **Top Viewed & Best-Selling Products Widget** — surface the existing `action_logs` table (`seen`, `add to cart`, `comment`, `rating`) on the Admin Dashboard
- [ ] **Public Guest Storefront Browsing** — allow visitors to browse `/shop` before signing in and prompt authentication only at cart/checkout
- [ ] **Soft Deletes & CSRF `DELETE` Forms** — add `SoftDeletes` on `products`, `categories`, and `users` so deleting records preserves order history, and convert remaining `GET` delete links (`deleteCategory`, `productDelete`, `adminDelete`, etc.) to CSRF-protected `DELETE` forms

### Priority 2 — Growth Features (High Importance, Medium Complexity)
- [ ] **Discounts & Promo Codes** — wire up the existing `discounts` table (`Discount` model) for percentage/fixed product discounts, sale badges (`-20%` with strikethrough original price), and checkout promo codes
- [ ] **Dashboard Revenue & Category Charts** — daily/monthly revenue trend and top-selling category charts with date-range filters (Today, 7 Days, 30 Days, Custom)
- [ ] **CSV / Excel & PDF Export** — export confirmed sales reports (`Sale Information`) to CSV/Excel and download PDF invoices/receipts for admins and customers
- [ ] **Order Notifications (Email / Telegram)** — notify admins via Email (Resend/Mailgun) or Telegram bot when a new order/payslip is submitted, and notify customers when orders are confirmed or rejected

### Priority 3 — Core POS Expansion (High Importance, Medium–High Complexity)
- [ ] **Inventory Stock History & Restock Audit Log** — track *why* stock changed (sale, manual restock, damaged/return, adjustment) instead of only overwriting the stock integer
- [ ] **In-Store POS Cashier Terminal (`/admin/pos`) + Printable Receipt** — walk-in cashier screen with fast search, category tabs, click-to-add tiles, live cart, cash tendered & change calculator or QR/bank transfer, instant confirmation & stock deduction, and 80mm thermal / A4 printable receipt

### Priority 4 — Storefront Enhancements (Medium Importance, Medium–High Complexity)
- [ ] **Wishlist / Save for Later** — allow customers to bookmark products to revisit or add to cart later
- [ ] **Product Variants** — support size, color, or flavor options with per-variant pricing and stock

---

## License

Licensed under the [MIT License](LICENSE).
