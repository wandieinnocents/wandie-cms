# Wandie CMS — Conversion Roadmap

The goal is to turn the copied-per-client application into **one multi-tenant SaaS platform**:
- one codebase
- one central database
- one database per client site ("tenant")
- a platform console for managing tenants
- a versioned REST API

Decisions made:

| Topic | Decision |
|---|---|
| Tenancy model | **Database per tenant** (stancl/tenancy v3) |
| Identification | **Subdomain** (`acme.wandiecms.com`) **or custom domain** (`www.acme.com`) |
| API auth | **Sanctum** personal access tokens, stored in each tenant's own DB |
| DB naming | Central: `wandie_cms_central`. Tenants: `wandie_cms_<tenant id>` |
| Shared reference data | Geography (countries → villages) is **central**, managed by platform admins |

---

## Phase 1 — Foundation ✅ (this change)

- [x] stancl/tenancy installed and configured (`config/tenancy.php`).
- [x] Migrations split: `database/migrations` (central) and `database/tenant-migrations` (per tenant).
- [x] `App\Models\Tenant` (name, status, plan) and `App\Models\CentralUser` (platform admins, `platform` guard).
- [x] Routes split:
  - `routes/web.php` = central platform console
  - `routes/tenant.php` → `routes/tenant_app.php` = every existing site and back-office route, unchanged
  - `routes/api.php` = tenant API
- [x] `TenantProvisioner` creates and imports tenants, plus artisan commands `tenants:create` and `tenants:import-legacy`.
- [x] Platform console at `/admin/tenants` (list, create, show, suspend, activate, delete).
- [x] Suspension enforced on the website and API (`tenant.active` middleware).
- [x] API v1 on Sanctum: `POST/DELETE /api/v1/auth/token`, `GET /api/v1/me`, `GET /api/v1/site`. JSON envelope `ApiResponse`, Resources under `Http/Resources/V1`.
- [x] Isolation fixes:
  - Queue moved to the central DB.
  - Pesapal token cache key prefixed per tenant.
  - Spatie permission cache keyed per tenant.
  - Stateful singletons changed to `scoped` and flushed on every tenant switch.
  - Rate limiter keyed by tenant and user.
  - Legacy JWTs bound to a tenant claim.
- [x] Geography moved to central:
  - Models use `CentralConnection`; CRUD lives in the platform console (`/admin/geography/...`).
  - No cross-database foreign keys.
  - `--with-geography` import option for legacy databases.
- [x] Unknown domains return 404 (JSON on `/api`).
- [x] `Api/v1` folder renamed to `Api/V1` (case-safe on Linux).
- [x] Documentation (this folder).

## Phase 2 — Isolation hardening and security (next)

1. **Tenant-aware public uploads.** `public/uploads` is still shared by every tenant.
   - Change `public_upload_path()` / `public_upload_url()` in `app/Helpers/Functions.php` to write to `public/uploads/tenants/{id}/...` for new files.
   - Existing stored paths keep working, because they are root-relative.
   - Add an artisan command that moves a legacy tenant's files.
2. **Cache:** move to Redis and enable `CacheTenancyBootstrapper`. Remove the manual key prefixes afterwards.
3. Fix the P1 audit findings:
   - Add permission middleware to the ~50 unprotected controllers.
   - Make logout a `POST`.
   - Move `/rave/callback` out of `auth`.
   - Remove the in-app `.env` editor for tenants.
4. `composer audit`: drop `minimum-stability: dev` and upgrade the vulnerable packages.
5. Add `Gate::before` for "Super Admin" and remove the scattered string checks.
6. Write feature tests for tenancy (see the verification list in the Tenancy Guide). Use a dedicated `wandie_cms_test_*` prefix.

## Phase 3 — Content API

1. **Read endpoints** for every public CMS module (blogs, services, projects, gallery, events, FAQs, team, partners, testimonials, sliders, banners, pages' heroes), plus the shop catalogue.
   - Return only active and published records, with pagination and `?filter[...]`.
2. **Write endpoints** behind Sanctum abilities, e.g. `blogs:write`, reusing the existing services and `ManagesCmsRecords` logic.
3. Form Requests for every CMS module (shared by the web and API controllers).
4. An OpenAPI document (`documentation/openapi.yaml`), generated or hand-maintained.

## Phase 4 — Platform features

1. Plans and limits (users, storage, modules per plan), enforced through `ModuleCatalog`.
2. Self-service sign-up and onboarding, queued provisioning (`shouldBeQueued(true)`), and email to the tenant admin.
3. Custom-domain verification (DNS TXT check) and automatic SSL (Caddy, or Forge/Ploi wildcard plus on-demand certificates).
4. Platform impersonation (stancl `UserImpersonation` feature) for support.
5. Tenant backups and restore. Usage metrics on the platform dashboard.

## Phase 5 — Clean-up and upgrade

1. Remove the legacy JWT endpoints and both JWT packages (after clients have moved to Sanctum).
2. Delete the dead modules:
   - Apartments/Tours/Bookings, unrouted controllers, `Auth/New` and `Auth/Old`, `CheckRole`.
   - The old tenant geography controllers, views and requests (`BackEnd/Districts|Counties|SubCounties|Parishes|Villages`); now unrouted.
   - The legacy local geography tables left in imported databases.
3. Replace `laravelcollective/html`.
4. Upgrade Laravel 9 → 10 → 11, plus stancl/tenancy to the latest version.
5. Collapse the repeated route blocks in `routes/cms.php` into a macro.

## Phase 6 — Delivery

1. CI: run Pint and the test suite on every PR. Deploy only from `main`, and never with `composer update` on the server.
2. A deploy script that runs:
   1. `migrate` (central)
   2. `tenants:migrate`
   3. cache rebuild
   4. queue restart
3. Docker or Sail for local development, with wildcard DNS.

---

## Migrating an existing client deployment

For each site that currently runs as its own copy:

1. Back up its database and `public/uploads`.
2. On the platform server, run `php artisan tenants:import-legacy <id> <their_db> <their domain(s)> --name="<Client>" --with-geography`.
   - `--with-geography` only fills central tables that are still empty. Import the client whose geography is most complete first.
3. `php artisan tenants:migrate --tenants=<id>`. This runs only the migrations the database is missing, e.g. the geography foreign-key drop.
4. Copy their uploads into `public/uploads` (until phase 2 per-tenant folders exist), and their `storage/app/*` into `storage/tenant<id>/app/`.
5. Point their DNS at the platform. Test login, the website and payments, then retire the old copy.
