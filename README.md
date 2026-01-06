# Multi-tenant Reporting App (Phase 1)

Production-ready scaffold for a **multi-tenant reporting web app** designed for shared hosting (cPanel).

## Tech

- PHP **8.2+**
- Laravel **11**
- MySQL
- Blade + Tailwind (via Vite build)
- Chart.js (CDN)

## Phase 1 features

- **Multi-tenant RBAC**
  - Roles: `ADMIN`, `USER` (stored on `users.role`)
  - Projects are assigned via `user_project` (many-to-many)
  - Strict authorization:
    - `USER` can only see assigned projects/reports
    - `ADMIN` can access all projects + admin screens

- **Admin UI** (`/admin/*`, admin only)
  - Users CRUD (create with password, set role)
  - Projects CRUD (all requested fields/toggles)
  - Assign projects to users
  - Monthly notes CRUD (per project/year/month)
  - Manual report generation form (Generate / Regenerate)

- **Reports**
  - `monthly_reports` table stores archive + JSON payload
  - `data_json` contains these keys (mock in Phase 1):
    - `visitorsOverview`, `channelsBreakdown`, `behavior`, `sales`, `goals`, `seo`, `keywordCom`, `demographics`
  - Manual generation is synchronous (no scheduler required in Phase 1)
  - Statuses: `READY`, `GENERATING`, `ERROR`, `PARTIAL`
  - `PARTIAL` includes `data_json.errors` per connector

- **Mock connectors**
  - `app/Services/Connectors/Ga4Connector.php`
  - `app/Services/Connectors/GscConnector.php`
  - `app/Services/Connectors/GoogleAdsConnector.php`
  - `app/Services/Connectors/KeywordComConnector.php`
  - Deterministic output per project + month

## Routes

- Auth:
  - `GET /login`, `POST /login`, `POST /logout`
- App:
  - `GET /archive`
  - `GET /projects/{project}/reports/{year}/{month}`
- Admin (ADMIN only):
  - `GET/POST /admin/users/*`
  - `GET/POST /admin/projects/*`
  - `GET/POST /admin/assignments`
  - `GET/POST /admin/reports/generate`
  - `GET/POST /admin/notes/*`

## Demo accounts (seeded)

- Admin: `admin@example.com` / `admin123`
- User: `user@example.com` / `user123`

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# Configure DB_* in .env (MySQL recommended)
php artisan migrate --seed

# Build assets
npm install
npm run build
```

Then serve via your preferred local stack (Laravel Herd, Valet, etc.).

## Shared hosting (cPanel) deployment

### 1) Upload code

Typical cPanel layout:

- Put the Laravel app in something like `~/apps/reporting-app`
- Set the **document root** to `~/apps/reporting-app/public`
  - Or (if you must use `public_html`) move `public/` contents into `public_html/` and update paths carefully (not recommended)

### 2) Install PHP dependencies

If your hosting supports SSH + Composer:

```bash
cd ~/apps/reporting-app
composer install --no-dev --optimize-autoloader
```

If Composer is not available on the server:

- Run `composer install --no-dev --optimize-autoloader` locally
- Upload the resulting `vendor/` folder to the server

### 3) Configure environment

Create `.env` (copy from `.env.example`) and set:

- `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`
- `DB_CONNECTION=mysql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

Generate an app key (SSH):

```bash
php artisan key:generate --force
```

Or generate locally and paste `APP_KEY=` into `.env`.

### 4) Run migrations + seed

```bash
php artisan migrate --force --seed
```

### 5) Storage + permissions

Ensure `storage/` and `bootstrap/cache/` are writable by the web user.

```bash
php artisan storage:link
```

### 6) Build and deploy frontend assets

This app uses Vite. On shared hosting you typically build locally:

```bash
npm install
npm run build
```

Upload:

- `public/build/`
- `public/build/manifest.json`

### 7) Log in

Go to `/login`, then:

- Admin: `admin@example.com` / `admin123`
- User: `user@example.com` / `user123`

## Notes

- Phase 1 is **manual generation only** (admin-triggered). No cron/scheduler required.
- Chart.js is loaded via CDN on the report view.
