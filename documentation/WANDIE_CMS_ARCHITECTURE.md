# Wandie CMS — Architecture

## 1. Overview

```
                        ┌──────────────────────────────────────────┐
  wandiecms.com  ─────► │ CENTRAL CONTEXT  (routes/web.php,        │
  (CENTRAL_DOMAINS)     │   routes/platform_api.php)               │──► wandie_cms_central
                        │  Platform console + /api/platform/v1:    │     tenants, domains,
                        │  tenants, domains, backups, geography    │     central_users,
                        │  guards: platform (session),             │     personal_access_tokens
                        │          platform-api (Sanctum)          │     (platform tokens),
                        └──────────────────────────────────────────┘     queue_jobs, failed_jobs,
                                                                         countries,
  acme.wandiecms.com ─┐ ┌──────────────────────────────────────────┐     districts … villages
  www.acme.com ───────┼►│ TENANT CONTEXT (routes/tenant.php,       │
  beta.wandiecms.com ─┘ │                 routes/api.php)          │──► wandie_cms_acme
                        │  Website, /login, /admin back office,    │     users, roles, website_settings,
                        │  /api/v1 (Sanctum)                       │     blogs, products, projects …
                        │  guard: web / sanctum (User)             │
                        └──────────────────────────────────────────┘
```

- **Central database** (`wandie_cms_central`):
  - the tenant registry (`tenants`, `domains`)
  - platform administrators (`central_users`) and their API tokens (`personal_access_tokens`)
  - the queue (`queue_jobs`, `failed_jobs`)
  - **shared reference data** (geography)
- **Tenant databases** (`wandie_cms_<id>`): everything that belongs to one client site — staff users, roles and permissions, CMS content, shop, projects, settings, API tokens.

## 2. Request lifecycle (tenant)

1. A request arrives for `acme.wandiecms.com`. Routes are registered in this order: `routes/platform_api.php`, `routes/api.php` and `routes/web.php` (by `RouteServiceProvider`), then `routes/tenant.php` (by `TenancyServiceProvider`). The central routes are bound to the central domains with `Route::domain()`, so they match there first; every other host falls through to the tenant routes.
2. Middleware stack on tenant routes:

   | Middleware | Purpose |
   |---|---|
   | `web` (or `api`) | standard Laravel group |
   | `InitializeTenancyByDomainOrSubdomain` | for `<sub>.<central domain>`, the `<sub>` part (e.g. `acme`) is looked up in `domains`. Any other host (e.g. `www.acme.com`) is looked up in full as a custom domain. If no match: **404** (JSON on `/api`) |
   | `PreventAccessFromCentralDomains` | tenant routes are never served on central hosts |
   | `tenant.active` (`EnsureTenantIsActive`) | **403** if the tenant is suspended |

3. Tenancy bootstrappers run (`config/tenancy.php`):
   - **Database:** the default connection now points at `wandie_cms_acme`.
   - **Filesystem:** `storage_path()` becomes `storage/tenantacme`, and the `local`/`public` disks are re-rooted.
   - **Queue:** jobs dispatched from here carry the tenant id and are re-initialised in the worker.
4. Listener `App\Listeners\Tenancy\ScopeTenantCaches`:
   - switches the spatie permission cache key to `spatie.permission.cache.tenant.acme`
   - drops scoped services (settings, modules, gateways)
5. The existing controllers run **unchanged**, because Eloquent now talks to the tenant database.

## 3. Folder map

```
app/
├── Console/Commands/
│   ├── TenantCreateCommand.php          tenants:create
│   └── TenantImportLegacyCommand.php    tenants:import-legacy
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                       CENTRAL platform console
│   │   │   ├── Auth/LoginController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── TenantController.php
│   │   │   └── GeographyController.php
│   │   ├── Api/Platform/                CENTRAL platform API (/api/platform/v1)
│   │   ├── Api/V1/                      TENANT API: one folder per section; Admin/ = back-office API
│   │   ├── BackEnd/                     TENANT back office (unchanged)
│   │   └── FrontEnd/                    TENANT placeholder page and online payment returns
│   ├── Middleware/
│   │   ├── EnsureTenantIsActive.php     alias tenant.active
│   │   └── EnsurePlatformAbility.php    alias platform.ability (platform API token abilities)
│   ├── Requests/Admin/StoreTenantRequest.php
│   └── Resources/
│       ├── V1/                          ContentResource, SiteResource, UserResource
│       └── Platform/TenantResource.php
├── Listeners/Tenancy/ScopeTenantCaches.php
├── Models/
│   ├── Tenant.php                       central
│   ├── CentralUser.php                  central (CentralConnection)
│   ├── Country|District|County|SubCounty|Parish|Village.php   central (CentralConnection)
│   └── … all other models               tenant
├── Providers/TenancyServiceProvider.php events, tenant route loading, 404 on unknown host
└── Services/
    ├── Tenancy/TenantContext.php        current tenant, cacheKey(), url()
    ├── Provisioning/TenantProvisioner.php  create / importLegacy / importGeography / suspend / delete
    ├── Platform/                        TenantManager, DomainManager, PlanLimits, TenantBackups,
    │                                    TenantUsage, GeographyService (console + platform API)
    ├── Website/<Section>/               content logic (website + site API)
    ├── Admin/<Section>/                 back-office API logic; Admin/Configuration/SettingsService
    └── Api/ApiResponse.php              JSON envelope (Api/Docs: Postman field catalogue)

database/
├── migrations/          CENTRAL: tenants, domains, central_users, queue, tokens, geography
├── tenant-migrations/   TENANT: every app table (run with tenants:migrate)
└── seeders/
    ├── CentralSeeder.php         countries + first platform admin
    ├── TenantDatabaseSeeder.php  reference data for a new tenant (no developer account)
    └── DatabaseSeeder.php        legacy single-site seeder (not used for tenants)

routes/
├── web.php          CENTRAL console (domain-bound)
├── platform_api.php CENTRAL platform API (domain-bound, /api/platform/v1)
├── tenant.php       wraps tenant_app.php in tenancy middleware
├── tenant_app.php   the original web routes (placeholder page + /admin back office)
├── website_public.php, cms.php   included by tenant_app.php
└── api.php          TENANT API (/api/v1)

documentation/       these guides; postman/ = the API collection and environments (php artisan api:postman)
```

## 4. Layering rules

| Layer | Responsibility | Must not |
|---|---|---|
| Routes | Map URL → controller, attach middleware | contain logic (the remaining legacy closures are tech debt) |
| Controllers | Validate (Form Request), call a service, return view/Resource | run multi-step business logic or raw SQL |
| Services (`app/Services/*`) | Business rules, transactions, integrations | read `request()` directly |
| Models | Relationships, scopes, casts | do CRUD orchestration (legacy `User` static methods are tech debt) |
| Resources (`Http/Resources/V1`) | API output shape | query the database (load relations in the controller) |

## 5. Central vs tenant: deciding where something belongs

| Put it in **central** when… | Put it in **tenant** when… |
|---|---|
| it describes the platform or the list of tenants | it is one client's business data |
| every tenant must see the same rows (geography, future: plans, currencies) | tenants must never see each other's rows |
| platform staff own it | the client's staff own it |

To make a model central:
1. Put its migration in `database/migrations`.
2. Add `use Stancl\Tenancy\Database\Concerns\CentralConnection;` to the model.
3. Use `exists:central.<table>,id` in validation rules.
4. **Never** create foreign keys from tenant tables to central tables. MySQL can't enforce them across databases; store plain indexed ids instead.

## 6. Identity and auth

| Who | Model / table | Guard | Where |
|---|---|---|---|
| Platform admin | `CentralUser` / `central_users` (central) | `platform` (session) | central domains, `/login`, `/admin/*` |
| Platform API client | `CentralUser` + central `personal_access_tokens` | `platform-api` (Sanctum, provider `central_users`) | central domains, `/api/platform/v1/*` |
| Tenant staff | `User` / `users` (tenant) | `web` (session) | tenant host, `/login`, `/admin/*` |
| API client | `User` + `personal_access_tokens` (tenant) | `sanctum` | tenant host, `/api/v1/*` |

- Tenant sessions are separated by host. **`SESSION_DOMAIN` must stay empty**: a shared parent cookie domain would make a login on `a.wandiecms.com` valid on `b.wandiecms.com`.
- Sanctum tokens live in each tenant database, so a token from tenant A can't be found in tenant B.
- Platform tokens live in the central database. The `sanctum` guard only accepts `User` tokenables and `platform-api` only `CentralUser`, so neither kind of token works on the other API even if ids collide.
