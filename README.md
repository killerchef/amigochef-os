# AmigoChef OS

Operational management system for a small catering / personal chef business in Portugal (**EUR**, **DD/MM/YYYY**, **pt-PT**, metric) — evolving into a multi-tenant catering SaaS.

**Phase 0:** Laravel foundation, auth, layout, Inventory Context.  
**Phase 0.5 (current):** Multi-tenant tenancy, Boss/Owner/Employee/Supplier roles, plans & seat limits (data), predefined rules + positions, supplier prices **per chef/tenant**.

Domain modules (Items, Recipes, Stock, …) are intentionally **not** implemented yet.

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

### Seeded logins (local only — change ASAP)

| Role | Email | Password |
|------|-------|----------|
| Boss | `boss@amigochef.local` | `password` |
| Owner (AmigoChef) | `chef@amigochef.local` | `password` |
| Employee | `colab@amigochef.local` | `password` |
| Supplier owner | `fornecedor@hortaverde.local` | `password` |
| Other chef owner | `owner@casadomar.local` | `password` |

Demo: supplier **Horta Verde** sells `tomate-rama` at **1,85 €** to AmigoChef and **2,20 €** to Casa do Mar.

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

## Tenancy & roles (Phase 0.5)

- **Boss** — platform admin: tenants, plans, global rules & positions.
- **Owner** — chef/catering tenant: full ops; manages employees and assigns **positions**.
- **Employee** — seat-limited by plan (1–5); permissions = position = set of predefined **rules**.
- **Supplier org** — linked to chefs; employees max 2; sets **per-chef** item prices (`supplier_item_prices`).
- Inventory Context remains and is now **tenant-scoped**.
- Traits: `BelongsToTenant`, `BelongsToInventoryContext`.

## Inventory Context (Phase 0 + 0.5)

- Active **tenant** and **context** stored in session and mirrored on the user.
- Middleware `EnsureTenant` + `EnsureInventoryContext`.
- Global selectors in the top bar.
- Use `BelongsToInventoryContext` on future stock/domain models.

## Deploy notes (cheap PHP host / InfinityFree)

1. Upload/pull code with `public/` as document root.
2. PHP 8.2+, MySQL; copy `.env.example` → `.env`; set `APP_URL`, `APP_KEY`, DB.
3. Run:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force --seed
npm ci && npm run build   # or ship public/build from CI
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. Writable `storage/` and `bootstrap/cache/`.
5. After Phase 0.5 deploy: re-run migrations + seed (or migrate only and create Boss manually). Seed passwords must be rotated on shared hosts.

## Phase 0.5 limitations

- No Items / Recipes / Stock domain modules (price rows use `item_key` until Phase 1).
- No payment provider / billing checkout — plan seat limits are data only.
- Portuguese UI strings are partial; Breeze forms still largely English.
- Nav placeholders for future modules remain «em breve».

## License

Proprietary — AmigoChef.
