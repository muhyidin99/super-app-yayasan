# AGENTS.md — super-app-yayasan

## Quick start

```bash
composer setup          # install deps, create .env, generate key, migrate, npm install+build
composer dev            # artisan serve + queue:listen + pail (logs) + vite (via concurrently)
composer test           # artisan config:clear then artisan test
```

## Stack

- **Laravel 12** (PHP ^8.2), **Tailwind CSS v4** with Vite, **SQLite** by default
- Single app — API-only backend with Sanctum SPA auth (`statefulApi()` in `bootstrap/app.php:21`)
- Entrypoints: `routes/api.php` (main app logic), `routes/web.php` (single welcome route)
- Namespaces: `App\` → `app/`, `Tests\` → `tests/`

## DB & env

- `.env` defaults to `DB_CONNECTION=sqlite` (no host/port)
- `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database` — migrations exist
- `database/database.sqlite` exists and is committed; `composer setup` copies `.env.example → .env`

## Tests

- **Unit** (`tests/Unit`): extend `PHPUnit\Framework\TestCase` — no Laravel container
- **Feature** (`tests/Feature`): extend `Tests\TestCase` — Laravel container, **in-memory SQLite**
- phpunit.xml overrides: `DB_CONNECTION=sqlite :memory:`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `SESSION_DRIVER=array`
- `RefreshDatabase` is **opt-in** — `ApiTest` uses it with `$seed = true` (runs `DatabaseSeeder`)
- `composer test` always runs `artisan config:clear` first

## Seeded test credentials

| Role | Login (email or username) | Password |
|------|--------------------------|----------|
| superadmin | `admin@yayasan.test` | `admin123` |
| guru | `ahmad.fauzi@yayasan.test` | `guru123` |

## Auth & RBAC

- Auth via **Sanctum** (token-based for API testing, SPA cookie-based in production)
- Role middleware: `middleware('role:superadmin,admin_yayasan')`
- Custom middleware aliased in `bootstrap/app.php`: `role`, `permission`
- Roles defined in `RoleSeeder`: superadmin, admin_yayasan, kepala_sekolah, wali_kelas, guru, bk, operator, dewan_pengasuh
- Login accepts `email` or `username` via `login` field (see `AuthController`)

## Code style & linting

- **Laravel Pint** (`vendor/bin/pint`) — PSR-12 based
- No `composer lint` script; run manually: `vendor/bin/pint`

## Architecture notes

- API controllers live in `app/Http/Controllers/Api/`
- All routes are under `/api/` prefix, authenticated via `auth:sanctum`
- Dashboard endpoint (`GET /api/dashboard`) returns ringkasan, akademik, keuangan, operasional
- `CheckRole` middleware supports comma-separated roles: `role:superadmin,admin_yayasan`
- Feature test `ApiTest` serves as the best example for writing new API tests

## Gotchas

- `composer dev` runs **4 concurrent processes** (server + queue + logs + vite) — kills all on Ctrl+C via `concurrently`
- Vite proxies Laravel; `npm run build` before production deploy
- No CI (no `.github/`), no Horizon/Spark/Nova/Breeze/etc
