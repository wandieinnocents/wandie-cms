# Wandie CMS — Module Development Guide

How to add a new content module (back office, website and API) in a way that stays tenant-safe. The worked example is a **"Case Studies"** module (`case_studies`); copy the closest existing module, **FAQs**, as a reference.

> First decide whether the data is **tenant** data (almost always) or **shared central** reference data (rare, e.g. geography). This guide covers tenant modules. For central data, see the [Tenancy Guide §4](WANDIE_CMS_TENANCY_GUIDE.md#4-shared-central-reference-data).

---

## 1. Checklist

| # | Step | File(s) |
|---|---|---|
| 1 | Tenant migration | `database/tenant-migrations/<date>_create_case_studies_table.php` |
| 2 | Model | `app/Models/CaseStudy.php` |
| 3 | Module registry entry | `config/website_modules.php` |
| 4 | Permission category and permissions | `database/seeders/PermissionCategoryTableSeeder.php`, `PermissionTableSeeder.php` |
| 5 | Form Request(s) | `app/Http/Requests/CaseStudies/*` |
| 6 | Back-office controller (`ManagesCmsRecords`) | `app/Http/Controllers/BackEnd/CaseStudies/CaseStudyController.php` |
| 7 | Routes | `routes/cms.php` (one `Route::cmsModule()` line) |
| 8 | Views | `resources/views/backend/pages_backend/case_studies/` |
| 9 | Website output (optional) | `FrontendContent` (read by the API; the website is a separate front-end) |
| 10 | API service, controller and route | `app/Services/Website/CaseStudies/CaseStudyService.php`, `app/Http/Controllers/Api/V1/CaseStudies/CaseStudyController.php`, `ContentRegistry`, `routes/api.php` |
| 11 | Roll out to tenants | `php artisan tenants:migrate` + `tenants:seed` (or a targeted seeder) |

## 2. Step by step

### 2.1 Migration (tenant)
```php
// database/tenant-migrations/2026_12_20_000000_create_case_studies_table.php
Schema::create('case_studies', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('summary')->nullable();
    $table->longText('body')->nullable();
    $table->string('image')->nullable();          // root-relative path, e.g. /uploads/website/case_studies/x.jpg
    $table->boolean('is_active')->default(true);
    $table->unsignedInteger('sort_order')->default(0);
    $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();   // tenant users: OK
    $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();
    $table->softDeletes();                        // required for trash/restore
});
```
- Foreign keys to **tenant** tables are fine.
- If you need a district or country, store `district_id` as a plain `unsignedBigInteger` with an index: **no foreign key to central tables**.

### 2.2 Model
A normal Eloquent model with `SoftDeletes`. **Don't** add `CentralConnection`; tenant models use the default connection, which tenancy points at the tenant DB.

### 2.3 Registry — `config/website_modules.php`
- Add the module to a section's `modules` list (this drives the sidebar and menu pages).
- Add its definition:
```php
'case_studies' => [
    'id' => 49,                       // = permission_categories.id (the module on/off switch)
    'label' => 'Case Studies',
    'section' => 'website_content',
    'permission' => 'case-study',     // prefix for permission names
    'route' => 'cms.case_studies.index',
    'icon' => 'briefcase',            // feather icon
    'actions' => ['list', 'create', 'show', 'edit', 'delete', 'restore', 'force-delete'],
],
```

### 2.4 Permissions
- Add `['id' => '49', 'name' => 'Case Studies']` to `PermissionCategoryTableSeeder`.
- Add one row per action to `PermissionTableSeeder`, e.g. `case-study-list`, `case-study-create`, … with `permission_category_id => '49'` and `guard_name => 'web'`.
- Give the Super Admin role the new permissions (`RolesTableSeeder` syncs all).

### 2.5 Controller
```php
class CaseStudyController extends Controller
{
    use ManagesCmsRecords;   // trash, restore, forceDelete, toggle, duplicateRecord, handleUploads

    protected string $modelClass = CaseStudy::class;
    protected string $viewPath = 'backend.pages_backend.case_studies';
    protected string $routeBase = 'cms.case_studies';
    protected string $label = 'Case study';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:case_studies');
        $this->middleware('permission:case-study-list', ['only' => ['index']]);
        $this->middleware('permission:case-study-show', ['only' => ['show']]);
        $this->middleware('permission:case-study-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:case-study-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:case-study-delete', ['only' => ['destroy']]);
        $this->middleware('permission:case-study-restore|case-study-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:case-study-restore', ['only' => ['restore']]);
        $this->middleware('permission:case-study-force-delete', ['only' => ['forceDelete']]);
    }

    // index/create/store/show/edit/update/destroy/duplicate: see FaqController
}
```
**Always** add the permission middleware. About 50 older controllers lack it (audit finding #1), so don't copy those.

### 2.6 Routes — `routes/cms.php`
These are included under `/admin` with the `cms.` name prefix, inside the tenant route group. One line registers the resource routes plus trash, restore, force-delete, toggle and duplicate:
```php
Route::cmsModule('case_studies', CaseStudyController::class);
```
Pass `idParameter: true` if the controller's extra actions take `{case_study}` instead of `{id}` (compare with an existing module). Check the result with `php artisan route:list --path=admin/case_studies`.

### 2.7 Views
Copy `resources/views/backend/pages_backend/faqs/` (index, create, edit, show, trash, includes) and adjust the fields. Use the shared partials in `resources/views/partials/cms/` (rich text, icon picker, duplicate button).

### 2.8 Uploads
- Use `handleUploads()` from the trait. Files go to `public/uploads/website/<module>/`, and the database stores root-relative paths.
- Don't write files any other way. `UploadService` puts them under `public/uploads/tenants/<id>/` and refuses other tenants' files.

### 2.9 API
The logic lives in a service; the controller only names it. See the [API Guide](WANDIE_CMS_API_GUIDE.md) for the full contract.

```php
// app/Services/Website/CaseStudies/CaseStudyService.php
class CaseStudyService extends ContentService
{
    protected string $key = 'case-studies';
    protected string $model = CaseStudy::class;
    protected string $module = 'case_studies';          // config/website_modules.php key
    protected string $folder = 'case_studies';          // upload folder
    protected ?string $request = CaseStudyRequest::class;    // app/Http/Requests/Cms
    protected array $filters = ['category_id'];
    protected array $search = ['title', 'summary'];
    protected array $uploads = ['image'];
}
```
```php
// app/Http/Controllers/Api/V1/CaseStudies/CaseStudyController.php
class CaseStudyController extends ContentApiController
{
    protected string $service = CaseStudyService::class;
}
```
Register the service in `ContentRegistry::SERVICES` (this also adds it to webhooks, usage figures and the Postman collection), then add one line to `routes/api.php`:
```php
Route::content('case-studies', CaseStudies\CaseStudyController::class);
```
- Public reads only return active, published records (`publicScope()`); override `filter()` or `attributes()` for custom behaviour.
- Writes need the `case-studies:write` (or `content:write`) token ability **and** the user's `case_studies-create|edit|delete` permission.
- Back-office (non-website) data follows the same pattern with `AdminRecordService`, `AdminRegistry`, `AdminApiController` and `Route::records()` under `/api/v1/admin`.
- Regenerate the Postman collection: `php artisan api:postman`.

### 2.10 Roll out
```bash
php artisan tenants:migrate                                   # new table in every tenant
php artisan tenants:run db:seed --option="class=PermissionCategoryTableSeeder" --option="force=true"
php artisan tenants:run db:seed --option="class=PermissionTableSeeder" --option="force=true"
php artisan tenants:run db:seed --option="class=RolesTableSeeder" --option="force=true"
```
- The seeders must be **idempotent** (`updateOrCreate` / `firstOrCreate`), because they run against existing tenants.
- The module starts in the state given by `ModuleCatalog` defaults. Each tenant's admin can switch it on or off.

## 3. Rules of thumb

- Don't add `static` caches or `singleton` services that hold tenant data; use `scoped()`.
- Prefix any `Cache::` key with `TenantContext::cacheKey()`.
- Don't hard-code module ids (`is_module_active(10)`); use the `config/website_modules.php` key.
- Check permissions by name. Don't compare role names in code.
- Keep controllers thin. Logic lives in services, grouped by section: `app/Services/Website/<Section>/` for website content, `app/Services/Admin/<Section>/` for the back office.
