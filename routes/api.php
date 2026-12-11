<?php

use App\Http\Controllers\Api\V1\About;
use App\Http\Controllers\Api\V1\Admin;
use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\Banners;
use App\Http\Controllers\Api\V1\Blog;
use App\Http\Controllers\Api\V1\Configuration;
use App\Http\Controllers\Api\V1\Contact;
use App\Http\Controllers\Api\V1\Engagement;
use App\Http\Controllers\Api\V1\Events;
use App\Http\Controllers\Api\V1\Faqs;
use App\Http\Controllers\Api\V1\Gallery;
use App\Http\Controllers\Api\V1\Pages;
use App\Http\Controllers\Api\V1\Partners;
use App\Http\Controllers\Api\V1\Programs;
use App\Http\Controllers\Api\V1\Projects;
use App\Http\Controllers\Api\V1\Resources;
use App\Http\Controllers\Api\V1\Services;
use App\Http\Controllers\Api\V1\Shop;
use App\Http\Controllers\Api\V1\Sliders;
use App\Http\Controllers\Api\V1\Team;
use App\Http\Controllers\Api\V1\Testimonials;
use App\Http\Controllers\Api\V1\Videos;
use App\Services\Admin\Configuration\SettingsService;
use App\Services\Platform\GeographyService;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant API Routes  (prefix /api, 'api' middleware group)
|--------------------------------------------------------------------------
|
| Every API call is made against a tenant host, e.g.
|   https://acme.wandiecms.com/api/v1/site
| The tenant is identified exactly like the website. See
| documentation/WANDIE_CMS_API_GUIDE.md.
|
*/

Route::middleware([
    InitializeTenancyByDomainOrSubdomain::class,
    PreventAccessFromCentralDomains::class,
    'tenant.active',
    'tenant.storage',
])->group(function () {

    /*
    | API v1 (Sanctum personal access tokens, stored in the tenant database)
    */
    Route::prefix('v1')->name('api.v1.')->group(function () {
        Route::post('/auth/token', [AuthTokenController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('auth.token.store');

        Route::middleware('auth:sanctum')->group(function () {
            Route::delete('/auth/token', [AuthTokenController::class, 'destroy'])->name('auth.token.destroy');
            Route::get('/me', [AuthTokenController::class, 'me'])->name('me');
            Route::get('/auth/tokens', [AuthTokenController::class, 'index'])->name('auth.tokens.index');
            Route::delete('/auth/tokens/{id}', [AuthTokenController::class, 'revoke'])->whereNumber('id')->name('auth.tokens.revoke');
        });

        /*
        | Site and pages
        */
        Route::get('/site', [Configuration\SiteController::class, 'show'])->name('site.show');
        Route::get('/modules', [Configuration\ModuleController::class, 'index'])->name('modules.index');
        Route::get('/pages', [Pages\PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}', [Pages\PageController::class, 'show'])->where('page', '[a-z_]+')->name('pages.show');
        Route::get('/about', [About\AboutPageController::class, 'show'])->name('about.show');

        // Shared geography lookups (central DB, read-only here; managed on the platform).
        Route::get('/geography/{type}', [Configuration\GeographyController::class, 'index'])
            ->where('type', implode('|', array_keys(GeographyService::TYPES)))->name('geography.index');
        Route::get('/geography/{type}/{id}', [Configuration\GeographyController::class, 'show'])
            ->where('type', implode('|', array_keys(GeographyService::TYPES)))->whereNumber('id')->name('geography.show');

        /*
        | Content modules: GET list and record are public; POST, PATCH and DELETE
        | need a Sanctum token with the "{module}:write" (or "content:write")
        | ability and the user's permission. See RouteServiceProvider::registerContentRouteMacro.
        | Logic: app/Services/Website/<Section>/<Module>Service.php
        */
        // Pages
        Route::content('page-heroes', Pages\PageHeroController::class);
        Route::content('call-to-actions', Pages\CallToActionController::class);

        // About / Organization
        Route::content('goals', About\GoalController::class);
        Route::content('core-values', About\CoreValueController::class);
        Route::content('objectives', About\ObjectiveController::class);
        Route::content('milestones', About\MilestoneController::class);
        Route::content('impact-statistics', About\ImpactStatisticController::class);
        Route::content('how-we-work', About\HowWeWorkController::class);
        Route::content('departments', About\DepartmentController::class);

        // Services
        Route::content('services', Services\ServiceController::class);
        Route::content('service-categories', Services\ServiceCategoryController::class);

        // Programs
        Route::content('programs', Programs\ProgramController::class);
        Route::content('program-categories', Programs\ProgramCategoryController::class);

        // Projects
        Route::content('projects', Projects\ProjectController::class);
        Route::content('project-categories', Projects\ProjectCategoryController::class);

        // Blog
        Route::content('blogs', Blog\BlogController::class);
        Route::content('blog-categories', Blog\BlogCategoryController::class);
        Route::content('blog-sub-categories', Blog\BlogSubCategoryController::class);

        // Team
        Route::content('team-members', Team\TeamMemberController::class);
        Route::content('team-member-categories', Team\TeamMemberCategoryController::class);

        // Events
        Route::content('events', Events\EventController::class);
        Route::content('event-categories', Events\EventCategoryController::class);

        // Gallery
        Route::content('gallery', Gallery\PhotoController::class);
        Route::content('gallery-albums', Gallery\AlbumController::class);

        // Videos
        Route::content('videos', Videos\VideoController::class);
        Route::content('video-categories', Videos\VideoCategoryController::class);

        // Resources (downloads)
        Route::content('resources', Resources\ResourceController::class);
        Route::content('resource-categories', Resources\ResourceCategoryController::class);

        // Testimonials
        Route::content('testimonials', Testimonials\TestimonialController::class);

        // Partners
        Route::content('partners', Partners\PartnerController::class);
        Route::content('partner-categories', Partners\PartnerCategoryController::class);

        // FAQs
        Route::content('faqs', Faqs\FaqController::class);
        Route::content('faq-categories', Faqs\FaqCategoryController::class);

        // Sliders and banners
        Route::content('sliders', Sliders\SliderController::class);
        Route::content('slider-placements', Sliders\SliderPlacementController::class);
        Route::content('banners', Banners\BannerController::class);
        Route::content('banner-placements', Banners\BannerPlacementController::class);

        // Engagement
        Route::content('announcements', Engagement\AnnouncementController::class);

        // Contact and configuration
        Route::content('areas-of-operation', Contact\AreaOfOperationController::class);
        Route::content('social-links', Configuration\SocialLinkController::class);

        /*
        | Public forms (same validation and services as the built-in website)
        */
        Route::get('/forms/contact', [Engagement\ContactInquiryController::class, 'subjects'])->name('forms.contact.subjects');
        Route::middleware('throttle:6,1')->group(function () {
            Route::post('/forms/contact', [Engagement\ContactInquiryController::class, 'store'])->name('forms.contact');
            Route::post('/forms/volunteer', [Engagement\VolunteerApplicationController::class, 'store'])->name('forms.volunteer');
        });

        /*
        | Shop
        */
        Route::get('/shop/catalog', [Shop\CatalogController::class, 'show'])->name('shop.catalog');
        Route::get('/shop/orders/{number}', [Shop\OrderController::class, 'show'])->middleware('throttle:30,1')->name('shop.orders.show');
        Route::middleware('throttle:10,1')->group(function () {
            Route::post('/shop/orders', [Shop\OrderController::class, 'store'])->name('shop.orders');
            Route::post('/shop/orders/{number}/pay', [Shop\OrderController::class, 'pay'])->name('shop.orders.pay');
            Route::post('/shop/quotations', [Shop\QuotationController::class, 'store'])->name('shop.quotations');
        });

        /*
        | Back office (/api/v1/admin/...): every call needs a Sanctum token with the
        | "{module}:read" / "{module}:write" (or "admin:read" / "admin:write")
        | ability and the same permission as the admin screen.
        | Logic: app/Services/Admin/<Section>/<Module>RecordService.php
        */
        Route::prefix('admin')->name('admin.')->middleware('auth:sanctum')->group(function () {
            Route::get('/modules', [Admin\ModuleController::class, 'index'])->name('modules.index');
            Route::get('/reports/stock', [Admin\Reports\StockReportController::class, 'index'])->name('reports.stock.index');
            Route::get('/reports/stock/{report}', [Admin\Reports\StockReportController::class, 'show'])->name('reports.stock.show');

            // Website configuration (single-record settings) and hero sections
            Route::get('/settings', [Admin\Configuration\SettingsController::class, 'index'])->name('settings.index');
            Route::get('/settings/{group}', [Admin\Configuration\SettingsController::class, 'show'])
                ->where('group', implode('|', array_keys(SettingsService::GROUPS)))->name('settings.show');
            Route::match(['put', 'patch'], '/settings/{group}', [Admin\Configuration\SettingsController::class, 'update'])
                ->where('group', implode('|', array_keys(SettingsService::GROUPS)))->name('settings.update');
            Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
            Route::get('/module-switches', [Admin\Configuration\ModuleSwitchController::class, 'index'])->name('module-switches.index');
            Route::match(['put', 'patch'], '/module-switches', [Admin\Configuration\ModuleSwitchController::class, 'update'])->name('module-switches.update');
            Route::get('/page-heroes', [Admin\Configuration\PageHeroController::class, 'index'])->name('page-heroes.index');
            Route::match(['put', 'patch'], '/page-heroes/{page}', [Admin\Configuration\PageHeroController::class, 'update'])
                ->where('page', '[a-z_]+')->name('page-heroes.update');

            // Inventory
            Route::records('brands', Admin\Inventory\BrandController::class);
            Route::records('units', Admin\Inventory\UnitController::class);
            Route::records('parent-product-categories', Admin\Inventory\ParentProductCategoryController::class);
            Route::records('product-categories', Admin\Inventory\ProductCategoryController::class);
            Route::records('product-sub-categories', Admin\Inventory\ProductSubCategoryController::class);
            Route::get('/products/export', [Admin\Inventory\ProductCsvController::class, 'export'])->name('products.export');
            Route::post('/products/import', [Admin\Inventory\ProductCsvController::class, 'import'])->name('products.import');
            Route::records('products', Admin\Inventory\ProductController::class);
            Route::records('stock-reconciliations', Admin\Inventory\StockReconciliationController::class);
            Route::patch('/discount-categories/{id}/toggle', [Admin\Inventory\DiscountCategoryController::class, 'toggle'])->whereNumber('id')->name('discount-categories.toggle');
            Route::records('discount-categories', Admin\Inventory\DiscountCategoryController::class);
            Route::records('product-discounts', Admin\Inventory\ProductDiscountController::class);
            // Purchasing
            Route::records('suppliers', Admin\Purchasing\SupplierController::class);
            Route::records('purchases', Admin\Purchasing\PurchaseController::class);
            // Sales
            Route::records('clients', Admin\Sales\ClientController::class);
            Route::records('orders', Admin\Sales\OrderController::class);
            Route::records('quotations', Admin\Sales\QuotationController::class);
            Route::records('payment-methods', Admin\Sales\PaymentMethodController::class);
            // Payments collected through Flutterwave: start, list, show, check again (no edit or delete).
            Route::get('/payments', [Admin\Sales\PaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments', [Admin\Sales\PaymentController::class, 'store'])->middleware('throttle:20,1')->name('payments.store');
            Route::get('/payments/{id}', [Admin\Sales\PaymentController::class, 'show'])->whereNumber('id')->name('payments.show');
            Route::post('/payments/{id}/verify', [Admin\Sales\PaymentController::class, 'verify'])->whereNumber('id')->middleware('throttle:30,1')->name('payments.verify');
            // Organisation
            Route::records('branches', Admin\Organisation\BranchController::class);
            Route::records('staff-positions', Admin\Organisation\StaffPositionController::class);
            // Engagement
            Route::records('contact-inquiries', Admin\Engagement\ContactInquiryController::class);
            Route::records('volunteer-applications', Admin\Engagement\VolunteerApplicationController::class);
            // Projects
            Route::get('/projects/dashboard', Admin\Projects\ProjectDashboardController::class)->name('projects.dashboard');
            Route::records('projects', Admin\Projects\ProjectController::class);
            Route::records('project-categories', Admin\Projects\ProjectCategoryController::class);
            Route::patch('/project-tasks/{id}/status', [Admin\Projects\ProjectTaskController::class, 'status'])->name('project-tasks.status');
            Route::records('project-tasks', Admin\Projects\ProjectTaskController::class);
            Route::records('project-task-categories', Admin\Projects\ProjectTaskCategoryController::class);
            Route::records('project-expenses', Admin\Projects\ProjectExpenseController::class);
            Route::records('project-expense-categories', Admin\Projects\ProjectExpenseCategoryController::class);
            Route::records('project-payment-deposits', Admin\Projects\ProjectPaymentDepositController::class);
            Route::records('project-statuses', Admin\Projects\ProjectStatusController::class);
            Route::records('project-staff-payment-budgets', Admin\Projects\ProjectStaffPaymentBudgetController::class);
            Route::records('project-staff-payments', Admin\Projects\ProjectStaffPaymentController::class);
            Route::records('seo', Admin\Configuration\SeoController::class);
            // Administration
            Route::records('users', Admin\Administration\UserController::class);
            Route::records('roles', Admin\Administration\RoleController::class);
        });
    });
});
