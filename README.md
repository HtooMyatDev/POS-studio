# POS Studio

![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white)
![Vite 8](https://img.shields.io/badge/Vite-8.x-646CFF?logo=vite&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?logo=docker&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-emerald)

A modern **Point of Sale (POS) & Online Storefront** built with **Laravel 13**, **Tailwind CSS 4**, **Alpine.js**, and **Vite 8**. It features a clean, light emerald-and-white interface with role-based access for **Super Admins**, **Admins**, and **Customers**.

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
- Customer messages inbox modal in the topbar
- **Super Admin only:** Payment method management, Admin account creation & deletion (protected against deleting super admins or self), and Customer management

### Authentication & Security

- Split-screen Login & Sign Up pages with optional **Google** & **GitHub** OAuth (Laravel Socialite)
- Role-based middleware (`auth`, `guest`, `admin`, `superadmin`, `user`)
- CSRF-protected `POST` API endpoints for cart, checkout, and order actions
- Ownership checks on cart items and product comments
- Cross-database compatible (SQLite, PostgreSQL, MySQL 8 / MariaDB strict mode)

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13, Laravel Breeze, Laravel Socialite, SweetAlert2 (`realrashid/sweet-alert` v8)
- **Frontend:** Vite 8, Tailwind CSS 4, Alpine.js 3, Axios
- **Database:** SQLite (default for local dev), PostgreSQL, or MySQL 8+
- **Testing:** PHPUnit 12 (in-memory SQLite)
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
│   └── Models/                # Eloquent models
├── database/
│   ├── migrations/            # SQLite, PostgreSQL & MySQL 8 compatible schema
│   └── seeders/               # Idempotent DatabaseSeeder (env-driven super admin)
├── docker/
│   └── entrypoint.sh          # Port binding, migrations, optional seed & cache warm-up
├── resources/
│   ├── css/app.css            # Tailwind CSS 4 entry point
│   ├── js/                    # Vite & Alpine.js entry points
│   └── views/
│       ├── admin/             # Admin Console (light emerald/white theme)
│       ├── authentication/    # Split-screen Login & Sign Up pages
│       └── user/              # Customer Storefront
├── routes/                    # web.php, auth.php, admin.php, user.php
├── tests/Feature/             # Auth, Profile & end-to-end PosWorkflowTest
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
- **Password:** `superuser@123`
- **Role:** `superadmin`

_(Change `ADMIN_EMAIL` and `ADMIN_PASSWORD` before deploying to production.)_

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

Tests run against an isolated in-memory SQLite database (`:memory:`), so your local `database/database.sqlite` is untouched.

---

## Environment Variables

| Variable                                    | Default               | Description                                              |
| ------------------------------------------- | --------------------- | -------------------------------------------------------- |
| `APP_NAME`                                  | `POS Studio`          | Application display name                                 |
| `APP_ENV`                                   | `local`               | Set to `production` when deployed (forces HTTPS URLs)    |
| `APP_KEY`                                   | —                     | Encryption key (`php artisan key:generate`)              |
| `APP_DEBUG`                                 | `true`                | Must be `false` in production                            |
| `APP_URL`                                   | `http://localhost`    | Public base URL of the app                               |
| `DB_CONNECTION`                             | `sqlite`              | `sqlite`, `pgsql`, or `mysql`                            |
| `DB_URL`                                    | —                     | Connection URI for PostgreSQL (Neon / Supabase / Render) |
| `ADMIN_NAME`                                | `Super Admin`         | Initial super admin display name                         |
| `ADMIN_EMAIL`                               | `superuser@gmail.com` | Initial super admin email (used by `DatabaseSeeder`)     |
| `ADMIN_PASSWORD`                            | `superuser@91022`     | Initial super admin password (change in production!)     |
| `RUN_SEEDER`                                | `false`               | Set to `true` in Docker to run `db:seed --force` on boot |
| `SESSION_SECURE_COOKIE`                     | `false`               | Set to `true` on HTTPS production hosts                              |
| `FILESYSTEM_DISK`                           | `local`               | Set to `r2` in production for persistent Cloudflare R2 uploads       |
| `AWS_ACCESS_KEY_ID` / `AWS_SECRET_ACCESS_KEY` | —                   | Cloudflare R2 API token credentials                                  |
| `AWS_BUCKET`                                | —                     | Cloudflare R2 bucket name (e.g. `pos-studio-media`)                  |
| `AWS_ENDPOINT`                              | —                     | R2 S3 endpoint (`https://<account-id>.r2.cloudflarestorage.com`)     |
| `AWS_URL`                                   | —                     | R2 public URL (`https://pub-xxxx.r2.dev` or custom domain)           |
| `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` | —                     | Optional Google OAuth credentials                                    |
| `GITHUB_CLIENT_ID` / `GITHUB_CLIENT_SECRET` | —                     | Optional GitHub OAuth credentials                        |

---

## Free Cloud Hosting & Deployment

| Option                                                     | Cost          | Database                                   | Trade-offs                                                                                                                                                          |
| ---------------------------------------------------------- | ------------- | ------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Render (Free Docker) + Neon / Supabase** _(Recommended)_ | **$0**        | Permanent free PostgreSQL on Neon/Supabase | Easiest setup (`render.yaml` included). Free web service sleeps after 15 min idle (~50s cold start). Avoid Render's free Postgres because it expires after 30 days. |
| **Koyeb (Free tier)**                                      | **$0**        | External PostgreSQL (Neon/Supabase)        | Native Docker support; similar 512 MB RAM and cold-start limits.                                                                                                    |
| **Fly.io**                                                 | Pay-as-you-go | External or Fly Postgres                   | No permanent free tier for new accounts (card required), great Laravel DX (`fly launch`).                                                                           |

### Deploy on Render + Neon/Supabase (Free)

This project ships with a production [`Dockerfile`](Dockerfile), [`docker/entrypoint.sh`](docker/entrypoint.sh), and [`render.yaml`](render.yaml).

1. **Create a free PostgreSQL database** on [Neon](https://neon.tech) or [Supabase](https://supabase.com) and copy the connection URI (`DB_URL`).
2. **Push this repository to GitHub.**
3. **Deploy on [Render](https://render.com):**
    - Click **New + → Blueprint** and connect your GitHub repo (`render.yaml` is detected automatically).
    - Fill in the required environment variables:
        - `APP_URL`: your assigned Render URL (e.g. `https://pos-studio.onrender.com`)
        - `DB_URL`: your Neon/Supabase PostgreSQL URI
        - `ADMIN_EMAIL` & `ADMIN_PASSWORD`: your production super admin credentials
    - Deploy! The container automatically runs migrations, seeds your initial super admin (idempotently), caches config/routes/views, and serves via Apache on `$PORT`.

> **Persistent Media Storage:** Set `FILESYSTEM_DISK=r2` along with the Cloudflare R2 environment variables above so uploaded product photos, payslips, and profile avatars persist across redeploys (free tier: 10 GB storage, $0 egress).

### Optional OAuth Callback URLs

Set your OAuth provider callback URLs to:

- `<APP_URL>/auth/google/callback`
- `<APP_URL>/auth/github/callback`

---

## License

MIT License.
