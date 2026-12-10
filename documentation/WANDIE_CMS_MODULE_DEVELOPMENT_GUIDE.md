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
| 7 | Routes | `routes/cms.php` |
| 8 | Views | `resources/views/backend/pages_backend/case_studies/` |
| 9 | Website output (optional) | `FrontendContent` / Blade under `resources/views/frontend` |
| 10 | API Resource and controller (optional) | `app/Http/Resources/V1/CaseStudyResource.php`, `app/Http/Controllers/Api/V1/CaseStudyController.php` |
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
These are included under `/admin` with the `cms.` name prefix, inside the tenant route group:
```php
// Case studies
Route::get('case_studies/trash', [CaseStudyController::class, 'trash'])->name('case_studies.trash');
Route::patch('case_studies/{id}/restore', [CaseStudyController::class, 'restore'])->name('case_studies.restore');
Route::delete('case_studies/{id}/force-delete', [CaseStudyController::class, 'forceDelete'])->name('case_studies.force-delete');
Route::patch('case_studies/{id}/toggle', [CaseStudyController::class, 'toggle'])->name('case_studies.toggle');
Route::post('case_studies/{id}/duplicate', [CaseStudyController::class, 'duplicate'])->name('case_studies.duplicate');
Route::resource('case_studies', CaseStudyController::class);
```

### 2.7 Views
Copy `resources/views/backend/pages_backend/faqs/` (index, create, edit, show, trash, includes) and adjust the fields. Use the shared partials in `resources/views/partials/cms/` (rich text, icon picker, duplicate button).

### 2.8 Uploads
- Use `handleUploads()` from the trait. Files go to `public/uploads/website/<module>/`, and the database stores root-relative paths.
- Don't write files any other way. Phase 2 will make these folders per-tenant in one place.

### 2.9 API (optional)
Follow the [API Guide §4](WANDIE_CMS_API_GUIDE.md#4-adding-an-endpoint-checklist):
```php
// app/Http/Resources/V1/CaseStudyResource.php
return [
    'id' => $this->id,
    'title' => $this->title,
    'slug' => $this->slug,
    'summary' => $this->summary,
    'body' => $this->body,
    'image' => $this->image ? url($this->image) : null,
    'updated_at' => optional($this->updated_at)->toIso8601String(),
];
```
```php
// routes/api.php, inside the v1 group
Route::get('/case-studies', [Api\V1\CaseStudyController::class, 'index']);
Route::get('/case-studies/{slug}', [Api\V1\CaseStudyController::class, 'show']);
```
Public read endpoints must only return `is_active` records.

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
- Keep controllers thin. Put logic you'd reuse in the API in `app/Services/<Module>/`.
