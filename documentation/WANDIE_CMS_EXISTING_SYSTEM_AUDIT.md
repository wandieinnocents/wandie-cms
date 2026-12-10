# Wandie CMS — Existing System Audit

**Snapshot of the single-site application** (taken in December 2026, before the multi-tenant conversion; repo commit `3fe07fb`).
This describes what was already there. For what changed, see [CONVERSION_ROADMAP](WANDIE_CMS_CONVERSION_ROADMAP.md) and [ARCHITECTURE](WANDIE_CMS_ARCHITECTURE.md).

---

## 1. Summary

Wandie CMS started life as a business back office (inventory, stock, purchases, projects, clients). A website CMS of about 36 content modules was later added on top, and that CMS drives a public "BuildMax" template site.

It was a **single-site application**: one database and one site per deployment. The repo has leftovers from several client deployments (africaglobalimpact, buildmax, businessmonitor/wanraninc, WANDIE-BI). That suggests each client got a **copy** of the code rather than an account on one shared platform. The multi-tenant conversion exists to fix that.

| Item | Value |
|---|---|
| Framework | Laravel `^9.19`, PHP `^8.0.2` (dev machine runs PHP 8.3) |
| Frontend build | Vite 3, Bootstrap 5.2, Sass (the `package.json` name is still `business_monitor_herd`) |
| Database | MySQL. ~170 migrations, ~120 tables |
| Auth | `laravel/ui` session login. The API uses JWT (`tymon/jwt-auth`), with `php-open-source-saver/jwt-auth` also installed. Sanctum was installed but unused |
| RBAC | `spatie/laravel-permission` v5 |
| Logging | `spatie/laravel-activitylog`, `haruncpi/laravel-user-activity`, `arcanedev/log-viewer` |
| Payments | Pesapal (custom gateway) and Flutterwave (`kingflamez/laravelrave`) |
| PDF / barcodes | dompdf, mpdf, milon/barcode |

## 2. Functional areas

### 2.1 Website CMS (`routes/cms.php`, `app/Http/Controllers/BackEnd/*`)
- **Content:** Services, Page heroes, Calls to action, How we work, Testimonials, Blogs (categories and sub-categories), Sliders and placements, Banners and placements, Gallery, Videos, FAQs, Events, Announcements, Programs, Website projects, Partners, Team members, Download resources.
- **About-page blocks:** Background, Mission/vision, Goals, Core values, Objectives, Milestones, Impact statistics, Departments, Areas of operation.
- **Site configuration:** Social links, Footer, Contact information, Contact inquiries, Volunteer applications, SEO, Website settings.
- Most of these use the `ManagesCmsRecords` trait (`app/Http/Controllers/Concerns/ManagesCmsRecords.php`), which adds trash, restore, force-delete, toggle, duplicate and upload handling.
- Modules are switched on and off through `permission_categories.is_module_active`, read by `ModuleCatalog`, `WebsiteModules` and the `module.active` middleware. The module registry is `config/website_modules.php`.

### 2.2 Shop, inventory and procurement
Products (categories, sub-categories, variants, prices, discounts, stock reconciliation), Brands, Units, Barcodes, Stores (stock sheet, movement, valuation, by-branch, expiry), Purchases, Suppliers, Orders, Quotations, Payments and Payment methods.

### 2.3 Projects
Project management with categories, tasks, expenses, payment deposits, staff payment budgets and payments, statuses and a dashboard. Eleven controllers sit on top of a service layer.

### 2.4 Organisation
Branches (stock locations, **not** tenants), Clients, Agents, Jobs, Staff positions, Users, Roles and Permissions.

### 2.5 Geography
Countries, Districts → Counties → Sub-counties → Parishes → Villages. These are reference data used by Clients, Agents and Areas of Operation.
> **Changed by the conversion:** geography now lives in the **central** database and is managed only by platform admins. See the [Tenancy Guide](WANDIE_CMS_TENANCY_GUIDE.md#4-shared-central-reference-data).

### 2.6 Leftovers from a booking/travel product
Apartments, Amenities, Bookings, Tours and Tour bookings. The controllers, observers and mailables exist, but **none of these routes are registered**.

### 2.7 Public website (`routes/website_public.php`)
- Mostly `Route::view` pages for the BuildMax template. Blade views pull content directly through `FrontendContent`, `WebsiteSettingsService` and model calls.
- The layout passes JSON to the template's JavaScript (`window.BM_*`).
- Real controllers exist only for blog, projects, contact, shop orders/quotes and payments.

### 2.8 API (`routes/api.php`)
- JWT login, register, logout, refresh and profile.
- JWT-protected branch CRUD.
- There was **no** content API.

## 3. Data and files

- **Uploads:**
  - Uploads go to `public/uploads/...` through helpers in `app/Helpers/Functions.php` (`public_upload_path()`, `public_upload_url()`, ...).
  - Paths are stored as root-relative URLs such as `/uploads/website/blogs/x.jpg`.
  - Volunteer CVs are the one exception: they go to `storage/app/volunteer_cvs`.
- **Settings:** site settings are key/value rows in `website_settings`, grouped as general, contact, footer, background, mission_vision and seo. They are read through `WebsiteSettingsService`.
- **Queue:** the database driver, using the `queue_jobs` table. The `jobs` table is the business "Jobs" module.
- **Seeding:** `DatabaseSeeder` loads reference data plus a hard-coded developer Super Admin. Demo website content comes from `php artisan website:seed-demo`.

## 4. Findings to fix

Priorities: **P1** security, **P2** correctness, **P3** maintainability.

| # | Pri | Finding | Where |
|---|---|---|---|
| 1 | P1 | About 50 back-office controllers have **no permission checks**; any logged-in user can reach them. This covers product categories, stores, purchases, suppliers, clients, branches, brands, units, payments, general settings, all of Projects, geography and record duplication | `app/Http/Controllers/BackEnd/**` |
| 2 | P1 | Logout is a **GET** closure with no CSRF protection | `routes/tenant_app.php` (formerly `web.php`) |
| 3 | P1 | `/rave/callback` sits inside the `auth` group, so the payment provider can't reach it | `routes/tenant_app.php` |
| 4 | P1 | `CreateAdminUserSeeder` creates a fixed developer account with a known password. Running it in client sites would be a shared backdoor | `database/seeders/CreateAdminUserSeeder.php` (tenants now use `TenantDatabaseSeeder` instead) |
| 5 | P1 | `composer.json` has `minimum-stability: dev` and `audit.block-insecure: false`. `composer audit` reports **91 advisories in 18 packages** | `composer.json` |
| 6 | P1 | An in-app `.env` editor exists (`/environment_settings`, `config/environment_defaults.php`). In a shared platform no tenant may edit the global `.env` | `GeneralSettingController` |
| 7 | P2 | Two JWT packages are installed side by side, and Sanctum was unused | `composer.json` |
| 8 | P2 | Unit tests target removed modules (Invoices, MobileMoney, AssetHire). `phpunit.xml` points at MySQL | `tests/` |
| 9 | P2 | Views are missing for routed pages, e.g. `backend.pages_backend.agents.create` returns a 500 | `resources/views/backend/pages_backend/agents` |
| 10 | P2 | The Payments back-office views are copies of the Counties screens and are not functional | `resources/views/backend/pages_backend/payments` |
| 11 | P2 | `LoginController::authenticated()` redirects the `buyer` role to `/relocate_apartments`, which doesn't exist | `app/Http/Controllers/Auth/LoginController.php` |
| 12 | P2 | `User` imports the non-existent `App\Models\EmergencyCase` and contains static CRUD methods (business logic in the model) | `app/Models/User.php` |
| 13 | P3 | About 20 controllers are never routed (Apartments, Tours, Bookings, Ammenities, Interviews, ActivityLogs, Analytics, `FrontEnd/About`, `Programme`, `Volunteer`, `PermissionController`, `DistrictsApiController`), plus backup files `Api/V1/Auth/New` and `Old` | various |
| 14 | P3 | `routes/cms.php` repeats the same six lines about 50 times. Three route-declaration styles are mixed | `routes/` |
| 15 | P3 | Module ids and role names are hard-coded (`is_module_active(10)`, `'Super Admin'` checked in about 42 places, with no `Gate::before`) | various |
| 16 | P3 | Very large classes: `WebsiteDemoDataSeeder` (873 lines), `ProductService` (603), `ProductCsvImportService` (526), `Functions.php` (516 lines of global helpers that run queries), `PurchaseService` (512) | `app/` |
| 17 | P3 | `laravelcollective/html` is abandoned | `composer.json` |
| 18 | P3 | CI only deploys (manual trigger, runs `composer update` on the server) and runs no tests. `deploy.sh` points at another app's path | `.github/workflows/ci.yml`, `deploy.sh` |
| 19 | P3 | Committed secrets: a Mapbox demo token (removed) and `.env.dusk.local` with DB credentials | repo |

## 5. Not present before the conversion

- No tenancy, no tenant-aware storage, cache or queue.
- No Eloquent API Resources, Policies or Form Requests for the CMS modules.
- No Docker or reproducible environment (Sail installed but not set up).
- Only `UserFactory` exists; there are no factories for testing modules.
