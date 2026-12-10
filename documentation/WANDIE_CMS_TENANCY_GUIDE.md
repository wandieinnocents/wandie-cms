# Wandie CMS — Tenancy Guide

How multi-tenancy works in Wandie CMS and the rules for writing code that stays tenant-safe. It uses [stancl/tenancy v3](https://tenancyforlaravel.com/docs/v3/) in multi-database mode.

---

## 1. Key concepts

| Term | Meaning |
|---|---|
| **Tenant** | One client site. A row in `tenants` (central DB); `id` is also the subdomain, e.g. `acme` |
| **Domain** | A row in `domains`. Either a bare subdomain (`acme`) or a full custom domain (`www.acme.com`). A tenant can have several |
| **Central context** | No tenant initialised. The default DB connection is the central DB |
| **Tenant context** | A tenant is initialised. The default DB connection is `wandie_cms_<id>`, and storage, queue and caches are scoped |

Configuration: `config/tenancy.php`. Environment variables:

```dotenv
DB_DATABASE=wandie_cms_central        # central DB (also the "central" connection)
TENANT_DB_PREFIX=wandie_cms_          # tenant DB = prefix + tenant id
CENTRAL_DOMAINS=wandiecms.test,127.0.0.1,localhost   # first one = base for subdomains
SESSION_DOMAIN=                       # MUST stay empty (see Architecture §6)
```

> Reserved tenant ids: `www admin api app mail central platform` (`TenantProvisioner::RESERVED_SUBDOMAINS`). `central` is reserved so that no tenant database can ever be called `wandie_cms_central`.

## 2. Day-to-day commands

```bash
# Central DB
php artisan migrate                                   # central migrations (database/migrations)
php artisan db:seed --class=CentralSeeder             # countries + platform admins (PlatformAdminSeeder)
php artisan db:seed --class=PlatformAdminSeeder       # only (re)sync platform admins

# Tenants
php artisan tenants:create "Acme Ltd" acme admin@acme.com [--domain=www.acme.com] [--plan=pro] [--password=...]
php artisan tenants:import-legacy oldsite old_db_name oldsite.wandiecms.com [www.old.com ...] --name="Old" [--with-geography]
php artisan tenants:list
php artisan tenants:migrate                           # all tenants (database/tenant-migrations)
php artisan tenants:migrate --tenants=acme            # one tenant
php artisan tenants:seed --tenants=acme               # runs TenantDatabaseSeeder
php artisan tenants:run website:seed-demo --tenants=acme   # any artisan command inside a tenant
php artisan tenants:rollback --tenants=acme
```

The same operations are available over HTTP in the **platform API** (`/api/platform/v1`, see the API Guide §4) and in the platform console.

**Provisioning** (`TenantProvisioner::create`, used by the command, the console and the platform API through `TenantManager::provision`):
1. Validate the id and domains. Central domains, reserved ids and duplicates are rejected.
2. `Tenant::create()` fires `TenantCreated`, which runs `CreateDatabase` then `MigrateDatabase`. This runs synchronously and takes about a minute for ~170 migrations.
3. Inside the tenant, with **no authenticated user**: run `TenantDatabaseSeeder`, set the site name and contact email, then create the tenant's **Super Admin**.
4. If any step fails, the tenant is deleted and its database dropped.

**Deleting:**
- A provisioned tenant: the tenant row and its **database are dropped**.
- An imported legacy tenant: only the registration is removed; its database is **kept**.

## 3. Writing migrations

| Where | Runs with | For |
|---|---|---|
| `database/migrations/` | `php artisan migrate` | central tables: platform and shared reference data |
| `database/tenant-migrations/` | `php artisan tenants:migrate` | everything that belongs to one site |

Rules:
- **Never** add a foreign key from a tenant table to a central table (or the other way round). Store an indexed `unsignedBigInteger` instead and validate it with `exists:central.<table>,id`.
- Tenant migrations must be safe on **legacy imported databases**, which already contain old tables. Use `Schema::hasTable` / `hasColumn` guards where a table might already exist.
- Never edit a migration that has already run on production tenants; add a new one.

## 4. Shared (central) reference data

Geography is central:
- **Tables:** `countries`, `districts`, `counties`, `sub_counties`, `parishes`, `villages`.
- **Models:** `Country`, `District`, `County`, `SubCounty`, `Parish`, `Village` use `CentralConnection`, so they always query the central DB, even from inside a tenant.
- **Managed by:** platform admins at `https://<central>/admin/geography/{countries|districts|counties|sub_counties|parishes|villages}`. The tenant back office no longer has these screens.
- **Tenant tables that reference them by plain id:** `clients.country_id`, `agents.district_id … village_id`, `areas_of_operation.country_id`, `areas_of_operation.district_id`.
- **Rules:**
  - Validation uses `exists:central.<table>,id` (see `AreaOfOperationController`).
  - Eager loading works (`AreaOfOperation::with('district')`), because each relation is its own query.
  - **`whereHas`, `join` or subqueries across central and tenant tables do not work.** Load the ids first and filter with `whereIn` instead.
- **Seeding:** countries are seeded by `CentralSeeder` (`CountriesSeeder` always writes to the `central` connection).
- **Legacy imports:** `--with-geography` copies a legacy database's geography into the central tables, keeping the ids, but **only into tables that are still empty**. Do this for the first (most complete) legacy site. For later ones, map their ids by hand if they differ.

## 5. Tenant-safety checklist (read before writing code)

| Area | Rule | Why |
|---|---|---|
| Cache | Wrap keys with `app(TenantContext::class)->cacheKey('my-key')` | With Redis or Memcached (`CACHE_DRIVER`) `CacheTenancyBootstrapper` tags every key per tenant and `cacheKey()` leaves keys as they are; with the file or database cache it is off (no tag support) and `cacheKey()` adds the tenant prefix |
| Singletons | Register stateful services with `$this->app->scoped()`, never `singleton()` | Queue workers serve many tenants in one process. `ScopeTenantCaches` flushes scoped instances on every tenant switch |
| Static properties | Don't keep tenant data in static properties | They survive across tenants in workers |
| Queue | Just `dispatch()`; the tenant is restored in the worker. Jobs are stored centrally (`config/queue.php` → `connection: central`) | One worker serves all tenants |
| Files (private) | Use `Storage::disk('local')`. It resolves to `storage/tenant<id>/app` | Done automatically by `FilesystemTenancyBootstrapper` |
| Files (public uploads) | Save through `UploadService` / `public_upload_path()`: new files go to `public/uploads/tenants/<id>/...` (`upload_root()`). Delete with `delete_public_upload()`, which refuses other tenants' files (`owned_upload_file()`) | `public/` is shared by every tenant |
| Assets | `asset()` is **global** (`asset_helper_tenancy=false`) so theme CSS/JS keeps working. Use `tenant_asset()` for tenant-owned files served through stancl's asset route | |
| Auth user ids | In central code (platform console) the default guard is `platform`, so `auth()->id()` is a **central** user id. Never write it into tenant tables (see `TenantProvisioner::withoutAuthenticatedUser`) | Broken foreign keys / wrong attribution |
| Permissions | spatie's cache key is switched per tenant automatically. After changing roles in code, call `app(PermissionRegistrar::class)->forgetCachedPermissions()` inside the tenant | |
| Global helpers | `app/Helpers/Functions.php` helpers query the **current** connection. Don't call them in central context | They'd hit the central DB |
| Config | Don't change `config()` per tenant at runtime unless you revert it. Prefer `website_settings` | |
| Rate limits | The `api` limiter is keyed by `tenant|user`. Do the same for custom limiters | User ids repeat across tenants |

## 6. Local development with Herd

1. `herd link wandiecms` (or open the project in Herd). Herd serves `wandiecms.test` **and any `*.wandiecms.test` subdomain** to the same app.
2. In `.env`: `DB_DATABASE=wandie_cms_central`, `CENTRAL_DOMAINS=wandiecms.test,127.0.0.1,localhost`. The MySQL user must be allowed to `CREATE DATABASE`.
3. `php artisan migrate && php artisan db:seed --class=CentralSeeder`.
4. `php artisan tenants:create "Demo" demo you@example.com`, then open `http://demo.wandiecms.test`.
5. To test a **custom domain** locally, add `127.0.0.1 www.demo-site.test` to `C:\Windows\System32\drivers\etc\hosts`, then `herd link` that name as well, and attach it with `--domain=www.demo-site.test`.
6. Run a worker for queued jobs: `php artisan queue:work`.

> Prefer Herd over `php artisan serve`: it serves every `*.wandiecms.test` subdomain. Command-line tools (curl, scripts) may not resolve Herd's wildcard subdomains; pin the host, e.g. `curl --resolve demo.wandiecms.test:80:127.0.0.1 http://demo.wandiecms.test/api/v1/site`.

## 7. Verifying isolation (manual or automated)

These checks are automated in `tests/Feature` (run `php vendor/bin/phpunit`; see `tests/TenancyTestCase.php`): `Tenancy/*` for resolution, sessions and uploads, `Api/*` for tokens, abilities and visibility, `Platform/*` for the console, platform API, plans, domains, webhooks and backups. Use the list below for a manual check on a new server.

- [ ] `demo.wandiecms.test/` → 200. `nope.wandiecms.test/` → 404. `wandiecms.test/admin/dashboard` (a tenant route on a central host) → 404.
- [ ] A token from `POST demo…/api/v1/auth/token` works on `demo…/api/v1/me` and gets **401** on `other…/api/v1/me`.
- [ ] A platform token (`POST <central>/api/platform/v1/auth/token`) gets **401** on `demo…/api/v1/me`; a site token gets **401** on `<central>/api/platform/v1/me`; `demo…/api/platform/v1/tenants` is **404**.
- [ ] Suspend a tenant in the console → its site and API return **403**. Activate → 200.
- [ ] Data created in tenant A is not visible in tenant B.
- [ ] A job dispatched in tenant A runs in tenant A (check a setting it writes).
- [ ] After `tenancy()->end()`, `PermissionRegistrar::$cacheKey` is back to `spatie.permission.cache`.
- [ ] Deleting a provisioned tenant drops its database and deletes `public/uploads/tenants/<id>` and `storage/tenant<id>` (backups stay). Deleting an imported one keeps all of it.
- [ ] Suspending a site in the console shows a `tenants.suspend` line under "Recent activity" on its page.
