# AmigoChef OS

Operational management system for a small catering / personal chef business in Portugal (**EUR**, **DD/MM/YYYY**, **pt-PT**, metric).

**Phase 0 (foundation):** Laravel monolith with Blade + Tailwind + Alpine, authentication, base layout/navigation, Inventory Context architecture (enforced), design system, and test foundation. Domain modules (Items, Recipes, Stock, …) are intentionally **not** implemented yet.

## Stack

- PHP 8.2+ / Laravel 12
- MySQL (recommended) or SQLite for local demos
- Blade, Tailwind CSS, Alpine.js
- Laravel Breeze (auth)
- Pest

## Quick start (local)

```bash
cp .env.example .env
composer install
php artisan key:generate

# MySQL (recommended) — create DB/user first, then:
php artisan migrate --seed

# Or SQLite for a quick try:
# touch database/database.sqlite
# set DB_CONNECTION=sqlite and DB_DATABASE=database/database.sqlite in .env
# php artisan migrate --seed

npm install
npm run build
php artisan serve
```

Default seeded user (local only):

- Email: `chef@amigochef.local`
- Password: `password`

Default inventory context: **AmigoChef — Geral**.

Dev with Vite hot reload:

```bash
composer run dev
```

Tests:

```bash
php artisan test
# or
./vendor/bin/pest
```

## Inventory Context (Phase 0)

- Active context is stored in **session** and mirrored on `users.active_inventory_context_id`.
- Middleware `EnsureInventoryContext` guarantees an active context for authenticated requests.
- Global selector in the top bar switches context via `POST /inventory-context/{id}/switch`.
- Trait `App\Models\Concerns\BelongsToInventoryContext` auto-scopes queries and stamps `inventory_context_id` on create — use this on all future domain models.
- Inactive contexts cannot be selected (policy + manager validation).

## Deploy notes (cheap PHP host)

Target: public web + mobile browser. Prefer free/cheap PHP + MySQL hosting (shared host, Railway, Render, Fly, etc.). No paid external APIs required for Phase 0.

### Shared PHP hosting (typical)

1. Upload code (or git pull) with `public/` as the web root / document root.
2. PHP 8.2+, extensions: `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`.
3. Create a MySQL database; copy `.env.example` → `.env`; set `APP_URL`, `APP_KEY`, DB credentials.
4. Run once (SSH or host panel console):

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force --seed
npm ci && npm run build   # or build assets in CI and commit public/build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Ensure `storage/` and `bootstrap/cache/` are writable.
6. Point the domain at `public/index.php` (not the project root).

### Platform-as-a-service (optional)

- **Railway / Render / Fly.io:** use a PHP/Laravel template or Dockerfile; attach a MySQL/Postgres addon (MySQL preferred to match production intent); set env vars from `.env.example`; build command `composer install && npm ci && npm run build`; start `php artisan migrate --force && php artisan serve` or a proper PHP-FPM + nginx image.
- Keep secrets in the platform env UI — never commit `.env`.

Live hosting can follow Phase 0 approval when credentials are available.

## Phase 0 limitations

- No Items / Recipes / Stock / Purchases / Production / Clients domain features.
- Nav entries for those modules are placeholders labeled **em breve**.
- No multi-tenant roles/permissions beyond basic auth + context switch policy.
- Portuguese UI strings are partial (layout/dashboard); Breeze forms still largely English until later localization passes.
- No production deployment is provisioned by this phase.

## License

Proprietary — AmigoChef.
