<?php

use App\Http\Controllers\BackEnd\Administration\ApiAccessController;
use App\Http\Controllers\BackEnd\Administration\ApiDocsController;
use App\Http\Controllers\BackEnd\Barcodes\BarcodeController;
use App\Http\Controllers\BackEnd\Branches\BranchController;
use App\Http\Controllers\BackEnd\Brands\BrandController;
use App\Http\Controllers\BackEnd\Clients\ClientController;
use App\Http\Controllers\BackEnd\GeneralSettings\GeneralSettingController;
use App\Http\Controllers\BackEnd\MenuPageController;
// use App\Http\Controllers\BackEnd\PriceTypes\PriceTypeController; // Price Types are not used in this project
use App\Http\Controllers\BackEnd\Orders\OrderController;
use App\Http\Controllers\BackEnd\Orders\QuotationController;
use App\Http\Controllers\BackEnd\PaymentMethods\PaymentMethodController;
use App\Http\Controllers\BackEnd\Payments\PaymentsController;
use App\Http\Controllers\BackEnd\Products\DiscountCategoryController;
use App\Http\Controllers\BackEnd\Products\ParentProductCategoryController;
use App\Http\Controllers\BackEnd\Products\ProductCategoryController;
use App\Http\Controllers\BackEnd\Products\ProductController;
use App\Http\Controllers\BackEnd\Products\ProductDiscountController;
use App\Http\Controllers\BackEnd\Products\ProductStockReconciliationController;
use App\Http\Controllers\BackEnd\Products\ProductSubCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectController;
use App\Http\Controllers\BackEnd\Projects\ProjectDashboardController;
use App\Http\Controllers\BackEnd\Projects\ProjectExpenseCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectExpenseController;
use App\Http\Controllers\BackEnd\Projects\ProjectPaymentDepositController;
use App\Http\Controllers\BackEnd\Projects\ProjectStaffPaymentBudgetController;
use App\Http\Controllers\BackEnd\Projects\ProjectStaffPaymentController;
use App\Http\Controllers\BackEnd\Projects\ProjectTaskCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectTaskController;
use App\Http\Controllers\BackEnd\Projects\StatusController;
use App\Http\Controllers\BackEnd\Purchases\PurchaseController;
use App\Http\Controllers\BackEnd\Records\RecordDuplicateController;
use App\Http\Controllers\BackEnd\StaffPosition\StaffPositionController;
use App\Http\Controllers\BackEnd\Stores\ProductExpiryController;
use App\Http\Controllers\BackEnd\Stores\StockByBranchController;
use App\Http\Controllers\BackEnd\Stores\StockMovementController;
use App\Http\Controllers\BackEnd\Stores\StockSheetController;
use App\Http\Controllers\BackEnd\Stores\StockValuationController;
use App\Http\Controllers\BackEnd\Stores\StoresController;
use App\Http\Controllers\BackEnd\Suppliers\SupplierController;
use App\Http\Controllers\BackEnd\Units\UnitController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Features\UserImpersonation;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/website_public.php';

// The admin platform: every page lives under /admin, menu pages under /admin/menu.
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', 'App\Http\Controllers\BackEnd\Dashboard\DashboardController@index')->name('dashboard.index');
    // The copy icon on admin lists (config/duplicable_records.php).
    Route::post('/duplicate/{resource}/{id}', RecordDuplicateController::class)->where(['resource' => '[a-z_]+', 'id' => '[0-9]+'])->name('records.duplicate');
    Route::get('/menu/supply-chain', [MenuPageController::class, 'supplyChain'])->name('menu.supply_chain');
    Route::get('/menu/inventory', [MenuPageController::class, 'inventory'])->name('menu.inventory');
    Route::get('/menu/projects', [MenuPageController::class, 'projects'])->name('menu.projects');
    Route::get('/menu/website-content', [MenuPageController::class, 'websiteContent'])->name('menu.website_content');
    Route::get('/menu/organization', [MenuPageController::class, 'organization'])->name('menu.organization');
    Route::get('/menu/website-configuration', [MenuPageController::class, 'websiteConfiguration'])->name('menu.website_configuration');
    Route::get('/menu/engagement', [MenuPageController::class, 'engagement'])->name('menu.engagement');
    Route::get('/menu/administration', [MenuPageController::class, 'administration'])->name('menu.administration');
    Route::get('/menu/super-admin', [MenuPageController::class, 'superAdmin'])->name('menu.super_admin');

    // branches
    Route::resource('/branches', BranchController::class);
    Route::post('/branches/store-ajax', [BranchController::class, 'storeAjax'])->name('branches.store-ajax');
    Route::get('/inactive_branches', [BranchController::class, 'get_inactive_branches'])->name('branches.inactive');
    Route::delete('/inactive_branches/force_delete_branch/{id}', [BranchController::class, 'force_delete_branch'])->name('branches.force_delete_branch');
    Route::patch('/inactive_branches/restore_inactive_branch/{id}', [BranchController::class, 'restore_inactive_branch'])->name('branches.restore_inactive_branch');

    // brands
    Route::resource('/brands', BrandController::class);
    Route::post('/brands/store-ajax', [BrandController::class, 'storeAjax'])->name('brands.store-ajax');
    Route::get('/inactive_brands', [BrandController::class, 'inactive_brands'])->name('brands.inactive');
    Route::delete('/inactive_brands/force_delete_brand/{id}', [BrandController::class, 'force_delete_brand'])->name('brands.force_delete_brand');
    Route::patch('/inactive_brands/restore_inactive_brand/{id}', [BrandController::class, 'restore_inactive_brand'])->name('brands.restore_inactive_brand');

    // units
    Route::resource('/units', UnitController::class);
    Route::post('/units/store-ajax', [UnitController::class, 'storeAjax'])->name('units.store-ajax');
    Route::get('/inactive_units', [UnitController::class, 'inactive_units'])->name('units.inactive_units');
    Route::delete('/inactive_units/force_delete_unit/{id}', [UnitController::class, 'force_delete_unit'])->name('units.force_delete_unit');
    Route::patch('/inactive_units/restore_inactive_unit/{id}', [UnitController::class, 'restore_inactive_unit'])->name('units.restore_inactive_unit');

    // price types
    // Route::resource('/price_types', PriceTypeController::class); // Price Types are not used in this project

    // parent product categories
    Route::resource('/parent_product_categories', ParentProductCategoryController::class);
    Route::post('/parent_product_categories/store-ajax', [ParentProductCategoryController::class, 'storeAjax'])->name('parent_product_categories.store-ajax');
    Route::get('/inactive_parent_product_categories', [ParentProductCategoryController::class, 'inactive_parent_product_categories'])->name('ppcategory.inactive_parent_product_categories');
    Route::delete('/inactive_parent_product_categories/force_delete_ppcategory/{id}', [ParentProductCategoryController::class, 'force_delete_ppcategory'])->name('ppcategory.force_delete_ppcategory');
    Route::patch('/inactive_parent_product_categories/restore_inactive_ppcategory/{id}', [ParentProductCategoryController::class, 'restore_inactive_ppcategory'])->name('ppcategory.restore_inactive_ppcategory');

    // product categories
    Route::resource('/product_categories', ProductCategoryController::class);
    Route::post('/product_categories/store-ajax', [ProductCategoryController::class, 'storeAjax'])->name('product_categories.store-ajax');
    Route::get('/inactive_product_categories', [ProductCategoryController::class, 'inactive_product_categories'])->name('pcategory.inactive_product_categories');
    Route::delete('/inactive_product_categories/force_delete_pcategory/{id}', [ProductCategoryController::class, 'force_delete_pcategory'])->name('pcategory.force_delete_pcategory');
    Route::patch('/inactive_product_categories/restore_inactive_pcategory/{id}', [ProductCategoryController::class, 'restore_inactive_pcategory'])->name('pcategory.restore_inactive_pcategory');

    // product sub categories (Parent Category > Category > Sub Category)
    Route::resource('/product_sub_categories', ProductSubCategoryController::class);
    Route::post('/product_sub_categories/store-ajax', [ProductSubCategoryController::class, 'storeAjax'])->name('product_sub_categories.store-ajax');
    Route::get('/inactive_product_sub_categories', [ProductSubCategoryController::class, 'inactive_product_sub_categories'])->name('pscategory.inactive_product_sub_categories');
    Route::delete('/inactive_product_sub_categories/force_delete_pscategory/{id}', [ProductSubCategoryController::class, 'force_delete_pscategory'])->name('pscategory.force_delete_pscategory');
    Route::patch('/inactive_product_sub_categories/restore_inactive_pscategory/{id}', [ProductSubCategoryController::class, 'restore_inactive_pscategory'])->name('pscategory.restore_inactive_pscategory');

    Route::get('/products/import/template', [ProductController::class, 'downloadImportTemplate'])->name('products.import.template');
    Route::get('/products/import/collar-csv', [ProductController::class, 'downloadCollarImportCsv'])->name('products.import.collar_csv');
    Route::post('/products/import', [ProductController::class, 'importCsv'])->name('products.import');
    // Website checkout orders and quotation requests
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('quotations', QuotationController::class)->only(['index', 'show', 'update', 'destroy']);

    // Products > Discount Categories
    Route::get('/discount_categories/trash', [DiscountCategoryController::class, 'trash'])->name('discount_categories.trash');
    Route::patch('/discount_categories/{id}/restore', [DiscountCategoryController::class, 'restore'])->name('discount_categories.restore');
    Route::delete('/discount_categories/{id}/force-delete', [DiscountCategoryController::class, 'forceDelete'])->name('discount_categories.force-delete');
    Route::patch('/discount_categories/{id}/toggle', [DiscountCategoryController::class, 'toggle'])->name('discount_categories.toggle');
    Route::post('/discount_categories/{id}/duplicate', [DiscountCategoryController::class, 'duplicate'])->name('discount_categories.duplicate');
    Route::resource('/discount_categories', DiscountCategoryController::class)->parameters(['discount_categories' => 'id']);
    // Products > Discounts (before the resource, so /products/discounts is not read as a product id)
    Route::get('/products/discounts', [ProductDiscountController::class, 'index'])->name('products.discounts.index');
    Route::post('/products/discounts', [ProductDiscountController::class, 'store'])->name('products.discounts.store');
    Route::put('/products/discounts/{product}', [ProductDiscountController::class, 'update'])->name('products.discounts.update');
    Route::delete('/products/discounts/{product}', [ProductDiscountController::class, 'destroy'])->name('products.discounts.destroy');
    Route::resource('products', ProductController::class);
    Route::get('/inactive_products', [ProductController::class, 'inactive_products'])->name('products.inactive_products');
    Route::delete('/inactive_products/force_delete_product/{id}', [ProductController::class, 'force_delete_product'])->name('products.force_delete_product');
    Route::patch('/inactive_products/restore_inactive_product/{id}', [ProductController::class, 'restore_inactive_product'])->name('products.restore_inactive_product');
    Route::post('/products/delete/delete_product_photo', [ProductController::class, 'delete_product_photo'])->name('products.delete_product_photo');
    Route::get('/stock/products/running_out_of_stock', [ProductController::class, 'running_out_of_stock'])->name('products.running_out_of_stock');
    Route::get('/stock/products/running_out_of_stock/print', [ProductController::class, 'print_running_out_of_stock'])->name('products.running_out_of_stock.print');
    Route::get('/stock/products/out_of_stock', [ProductController::class, 'out_of_stock'])->name('products.out_of_stock');
    Route::get('/stock/products/out_of_stock/print', [ProductController::class, 'print_out_of_stock'])->name('products.out_of_stock.print');
    Route::resource('product_stock_reconciliation', ProductStockReconciliationController::class);
    Route::get('/product_stock_reconciliation/print/pdf', [ProductStockReconciliationController::class, 'print'])->name('product_stock_reconciliation.print');
    Route::post('/get_product_details', [ProductStockReconciliationController::class, 'get_product_details'])->name('products.get_product_details');
    Route::any('/products/product_records/filter', [ProductController::class, 'search_products'])->name('products.search');

    // stores - stock management
    Route::get('/stores', [StoresController::class, 'index'])->name('stores.index');
    Route::get('/stores/stock_sheets', [StockSheetController::class, 'index'])->name('stock_sheets.index');
    Route::get('/stores/stock_sheets/print', [StockSheetController::class, 'print'])->name('stock_sheets.print');
    Route::get('/stores/stock_movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
    Route::get('/stores/stock_movements/print', [StockMovementController::class, 'print'])->name('stock_movements.print');
    Route::get('/stores/stock_valuation', [StockValuationController::class, 'index'])->name('stock_valuation.index');
    Route::get('/stores/stock_valuation/print', [StockValuationController::class, 'print'])->name('stock_valuation.print');
    Route::get('/stores/stock_by_branch', [StockByBranchController::class, 'index'])->name('stock_by_branch.index');
    Route::get('/stores/stock_by_branch/print', [StockByBranchController::class, 'print'])->name('stock_by_branch.print');
    Route::get('/stores/product_expiry', [ProductExpiryController::class, 'index'])->name('product_expiry.index');
    Route::get('/stores/product_expiry/print', [ProductExpiryController::class, 'print'])->name('product_expiry.print');

    // purchases
    Route::get('/purchases/paid', [PurchaseController::class, 'paid'])->name('purchases.paid');
    Route::get('/purchases/partial', [PurchaseController::class, 'partial'])->name('purchases.partial');
    Route::get('/purchases/unpaid', [PurchaseController::class, 'unpaid'])->name('purchases.unpaid');
    Route::any('/purchases/purchases_records/filter', [PurchaseController::class, 'search_purchases'])->name('purchases.search');
    Route::resource('purchases', PurchaseController::class);

    // barcode
    Route::get('/products/barcodes/product_bar_codes_list', [BarcodeController::class, 'product_bar_codes_list'])->name('products.product_bar_codes_list');

    Route::resource('general_settings', GeneralSettingController::class);
    // Route::resource('general_settings', GeneralSettingController::class);
    Route::get('/settings/activate_modules', [GeneralSettingController::class, 'activate_modules'])
        ->middleware('role:Admin|Super Admin')
        ->name('settings.activate_modules');
    Route::post('/settings/activate_modules/store', [GeneralSettingController::class, 'store_activated_modules'])
        ->middleware('role:Admin|Super Admin')
        ->name('settings.store_activated_modules');

    // suppliers
    Route::resource('/suppliers', 'App\Http\Controllers\BackEnd\Suppliers\SupplierController');
    Route::post('/suppliers/store-ajax', [SupplierController::class, 'storeAjax'])->name('suppliers.store-ajax');
    Route::any('/suppliers/supplier_records/filter', [SupplierController::class, 'search_suppliers'])->name('suppliers.search');

    Route::get('/clients/ajax-search', [ClientController::class, 'ajaxSearch'])->name('clients.ajax-search')->middleware('permission:search-clients-records');
    Route::resource('/clients', 'App\Http\Controllers\BackEnd\Clients\ClientController');
    Route::post('/clients/store-ajax', [ClientController::class, 'storeAjax'])->name('clients.store-ajax');
    Route::any('/clients/client_records/filter', [ClientController::class, 'search_clients'])->name('clients.search');

    Route::resource('staff_positions', StaffPositionController::class);

    // payment methods
    Route::resource('payment_methods', PaymentMethodController::class);
    Route::post('/payment_methods/store-ajax', [PaymentMethodController::class, 'storeAjax'])->name('payment_methods.store-ajax');

    // project categories
    Route::resource('project_categories', ProjectCategoryController::class);

    // projects
    Route::get('projects/analytics/dashboard', [ProjectDashboardController::class, 'projects_dashboard'])->name('projects.dashboard');
    Route::get('projects/mine', [ProjectController::class, 'my_projects'])->name('projects.mine');
    Route::resource('projects', ProjectController::class);
    Route::resource('project_task_categories', ProjectTaskCategoryController::class);
    Route::patch('project_tasks/{project_task}/status', [ProjectTaskController::class, 'update_status'])->name('project_tasks.update_status');
    Route::resource('project_tasks', ProjectTaskController::class);
    Route::resource('statuses', StatusController::class);
    Route::resource('project_expenses', ProjectExpenseController::class);
    Route::resource('project_expense_categories', ProjectExpenseCategoryController::class);
    Route::resource('project_payment_deposits', ProjectPaymentDepositController::class);

    // Geography (districts, counties, sub-counties, parishes, villages) is shared
    // reference data managed by platform admins in the central console
    // (/admin/geography on the central domain). Tenants only read it.

    // payments
    Route::resource('payments', PaymentsController::class)
        ->only(['create', 'store'])->middleware('role:Super Admin|Admin');

    // roles and permissions
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    // API access: connection details and API tokens for a separate front-end
    Route::get('api-access', [ApiAccessController::class, 'index'])->name('api_access.index');
    Route::post('api-access/tokens', [ApiAccessController::class, 'store'])->name('api_access.store');
    Route::delete('api-access/tokens/{token}', [ApiAccessController::class, 'destroy'])->whereNumber('token')->name('api_access.destroy');
    // API docs: every site API endpoint with its fields and example responses
    Route::get('api-docs', [ApiDocsController::class, 'index'])->name('api_docs.index');
    Route::get('api-docs/{page}', [ApiDocsController::class, 'show'])->where('page', '[a-z0-9-]+')->name('api_docs.show');

    // project staff payment budgets
    Route::resource('project_staff_payment_budgets', ProjectStaffPaymentBudgetController::class);
    Route::resource('project_staff_payments', ProjectStaffPaymentController::class);
    // website management modules (route names keep the cms. prefix)
    Route::name('cms.')->group(base_path('routes/cms.php'));

});

// Flutterwave (Rave) returns the payer here; it is not logged in to the admin, so this
// must be outside the auth group. The controller verifies the transaction with Rave.
Route::get('/admin/rave/callback', [PaymentsController::class, 'callback'])->name('callback');

// Platform support: the platform console signs in here as the site's admin with a
// one-time token (stancl UserImpersonation, 60 seconds).
Route::get('/impersonate/{token}', fn (string $token) => UserImpersonation::makeResponse($token))
    ->where('token', '[A-Za-z0-9]+')->name('impersonate');

// Addresses from before the /admin move keep working for old bookmarks.
Route::redirect('/dashboard', '/admin/dashboard', 301);
Route::get('/cms/{path}', function (string $path) {
    // The website Projects module now lives at /admin/website_projects.
    return redirect('/admin/'.preg_replace('#^projects(?=/|$)#', 'website_projects', $path), 301);
})->where('path', '.*');

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
]);
// Logout is POST /logout (Auth::routes above). The old GET address only sends people
// back to the dashboard, so a link or image elsewhere cannot log anyone out.
Route::get('/logout', fn () => redirect('/admin/dashboard'));
