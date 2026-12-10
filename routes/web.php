<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\BackEnd\Payments\PaymentsController;
use App\Http\Controllers\BackEnd\Branches\BranchController;
use App\Http\Controllers\BackEnd\Brands\BrandController;
use App\Http\Controllers\BackEnd\Units\UnitController;
// use App\Http\Controllers\BackEnd\PriceTypes\PriceTypeController; // Price Types are not used in this project
use App\Http\Controllers\BackEnd\Products\ParentProductCategoryController;
use App\Http\Controllers\BackEnd\Products\ProductCategoryController;
use App\Http\Controllers\BackEnd\Products\ProductController;
use App\Http\Controllers\BackEnd\Barcodes\BarcodeController;
use App\Http\Controllers\BackEnd\Products\ProductStockReconciliationController;
use App\Http\Controllers\BackEnd\Stores\StoresController;
use App\Http\Controllers\BackEnd\Stores\StockSheetController;
use App\Http\Controllers\BackEnd\Stores\StockMovementController;
use App\Http\Controllers\BackEnd\Stores\StockValuationController;
use App\Http\Controllers\BackEnd\Stores\StockByBranchController;
use App\Http\Controllers\BackEnd\Stores\ProductExpiryController;
use App\Http\Controllers\BackEnd\Purchases\PurchaseController;
use App\Http\Controllers\BackEnd\GeneralSettings\GeneralSettingController;
use App\Http\Controllers\BackEnd\Clients\ClientController;
use App\Http\Controllers\BackEnd\Suppliers\SupplierController;
use App\Http\Controllers\BackEnd\StaffPosition\StaffPositionController;
use App\Http\Controllers\BackEnd\PaymentMethods\PaymentMethodController;
use App\Http\Controllers\BackEnd\Projects\ProjectCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectController;
use App\Http\Controllers\BackEnd\Projects\ProjectTaskCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectTaskController;
use App\Http\Controllers\BackEnd\Projects\ProjectExpenseController;
use App\Http\Controllers\BackEnd\Projects\ProjectExpenseCategoryController;
use App\Http\Controllers\BackEnd\Projects\ProjectPaymentDepositController;
use App\Http\Controllers\BackEnd\Projects\ProjectStaffPaymentBudgetController;
use App\Http\Controllers\BackEnd\Projects\ProjectStaffPaymentController;
use App\Http\Controllers\BackEnd\Projects\ProjectDashboardController;
use App\Http\Controllers\BackEnd\MenuPageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/website_public.php';

Route::get('/', [\App\Http\Controllers\FrontEnd\HomeController::class, 'index'])->name('home');

// The admin platform: every page lives under /admin, menu pages under /admin/menu.
Route::prefix('admin')->middleware('auth')->group(function () {
        Route::redirect('/', '/admin/dashboard');
        Route::get('/dashboard', 'App\Http\Controllers\BackEnd\Dashboard\DashboardController@index')->name('dashboard.index');
        // The copy icon on admin lists (config/duplicable_records.php).
        Route::post('/duplicate/{resource}/{id}', \App\Http\Controllers\BackEnd\Records\RecordDuplicateController::class)->where(['resource' => '[a-z_]+', 'id' => '[0-9]+'])->name('records.duplicate');
        Route::get('/menu/supply-chain', [MenuPageController::class, 'supplyChain'])->name('menu.supply_chain');
        Route::get('/menu/inventory', [MenuPageController::class, 'inventory'])->name('menu.inventory');
        Route::get('/menu/projects', [MenuPageController::class, 'projects'])->name('menu.projects');
        Route::get('/menu/website-content', [MenuPageController::class, 'websiteContent'])->name('menu.website_content');
        Route::get('/menu/organization', [MenuPageController::class, 'organization'])->name('menu.organization');
        Route::get('/menu/website-configuration', [MenuPageController::class, 'websiteConfiguration'])->name('menu.website_configuration');
        Route::get('/menu/engagement', [MenuPageController::class, 'engagement'])->name('menu.engagement');
        Route::get('/menu/administration', [MenuPageController::class, 'administration'])->name('menu.administration');

        // branches
        Route::resource('/branches', BranchController::class);
        Route::post('/branches/store-ajax', [BranchController::class, 'storeAjax'])->name('branches.store-ajax');
        Route::get('/inactive_branches', [BranchController::class, 'get_inactive_branches'])->name('branches.inactive');
        Route::delete('/inactive_branches/force_delete_branch/{id}', [BranchController::class, 'force_delete_branch'])->name('branches.force_delete_branch');
        Route::patch('/inactive_branches/restore_inactive_branch/{id}', [BranchController::class, 'restore_inactive_branch'])->name('branches.restore_inactive_branch');

        //brands
        Route::resource('/brands', BrandController::class);
        Route::post('/brands/store-ajax', [BrandController::class, 'storeAjax'])->name('brands.store-ajax');
        Route::get('/inactive_brands', [BrandController::class, 'inactive_brands'])->name('brands.inactive');
        Route::delete('/inactive_brands/force_delete_brand/{id}', [BrandController::class, 'force_delete_brand'])->name('brands.force_delete_brand');
        Route::patch('/inactive_brands/restore_inactive_brand/{id}', [BrandController::class, 'restore_inactive_brand'])->name('brands.restore_inactive_brand');

        //units
        Route::resource('/units', UnitController::class);
        Route::post('/units/store-ajax', [UnitController::class, 'storeAjax'])->name('units.store-ajax');
        Route::get('/inactive_units', [UnitController::class, 'inactive_units'])->name('units.inactive_units');
        Route::delete('/inactive_units/force_delete_unit/{id}', [UnitController::class, 'force_delete_unit'])->name('units.force_delete_unit');
        Route::patch('/inactive_units/restore_inactive_unit/{id}', [UnitController::class, 'restore_inactive_unit'])->name('units.restore_inactive_unit');

        //price types
        // Route::resource('/price_types', PriceTypeController::class); // Price Types are not used in this project

        //parent product categories 
        Route::resource('/parent_product_categories', ParentProductCategoryController::class);
        Route::post('/parent_product_categories/store-ajax', [ParentProductCategoryController::class, 'storeAjax'])->name('parent_product_categories.store-ajax');
        Route::get('/inactive_parent_product_categories', [ParentProductCategoryController::class, 'inactive_parent_product_categories'])->name('ppcategory.inactive_parent_product_categories');
        Route::delete('/inactive_parent_product_categories/force_delete_ppcategory/{id}', [ParentProductCategoryController::class, 'force_delete_ppcategory'])->name('ppcategory.force_delete_ppcategory');
        Route::patch('/inactive_parent_product_categories/restore_inactive_ppcategory/{id}', [ParentProductCategoryController::class, 'restore_inactive_ppcategory'])->name('ppcategory.restore_inactive_ppcategory');

        //product categories
        Route::resource('/product_categories', ProductCategoryController::class);
        Route::post('/product_categories/store-ajax', [ProductCategoryController::class, 'storeAjax'])->name('product_categories.store-ajax');
        Route::get('/inactive_product_categories', [ProductCategoryController::class, 'inactive_product_categories'])->name('pcategory.inactive_product_categories');
        Route::delete('/inactive_product_categories/force_delete_pcategory/{id}', [ProductCategoryController::class, 'force_delete_pcategory'])->name('pcategory.force_delete_pcategory');
        Route::patch('/inactive_product_categories/restore_inactive_pcategory/{id}', [ProductCategoryController::class, 'restore_inactive_pcategory'])->name('pcategory.restore_inactive_pcategory');

        //product sub categories (Parent Category > Category > Sub Category)
        Route::resource('/product_sub_categories', \App\Http\Controllers\BackEnd\Products\ProductSubCategoryController::class);
        Route::post('/product_sub_categories/store-ajax', [\App\Http\Controllers\BackEnd\Products\ProductSubCategoryController::class, 'storeAjax'])->name('product_sub_categories.store-ajax');
        Route::get('/inactive_product_sub_categories', [\App\Http\Controllers\BackEnd\Products\ProductSubCategoryController::class, 'inactive_product_sub_categories'])->name('pscategory.inactive_product_sub_categories');
        Route::delete('/inactive_product_sub_categories/force_delete_pscategory/{id}', [\App\Http\Controllers\BackEnd\Products\ProductSubCategoryController::class, 'force_delete_pscategory'])->name('pscategory.force_delete_pscategory');
        Route::patch('/inactive_product_sub_categories/restore_inactive_pscategory/{id}', [\App\Http\Controllers\BackEnd\Products\ProductSubCategoryController::class, 'restore_inactive_pscategory'])->name('pscategory.restore_inactive_pscategory');

        Route::get('/products/import/template', [ProductController::class, 'downloadImportTemplate'])->name('products.import.template');
        Route::get('/products/import/collar-csv', [ProductController::class, 'downloadCollarImportCsv'])->name('products.import.collar_csv');
        Route::post('/products/import', [ProductController::class, 'importCsv'])->name('products.import');
        // Website checkout orders and quotation requests
        Route::resource('orders', \App\Http\Controllers\BackEnd\Orders\OrderController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('quotations', \App\Http\Controllers\BackEnd\Orders\QuotationController::class)->only(['index', 'show', 'update', 'destroy']);

        // Products > Discount Categories
        Route::get('/discount_categories/trash', [\App\Http\Controllers\BackEnd\Products\DiscountCategoryController::class, 'trash'])->name('discount_categories.trash');
        Route::patch('/discount_categories/{id}/restore', [\App\Http\Controllers\BackEnd\Products\DiscountCategoryController::class, 'restore'])->name('discount_categories.restore');
        Route::delete('/discount_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\Products\DiscountCategoryController::class, 'forceDelete'])->name('discount_categories.force-delete');
        Route::patch('/discount_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\Products\DiscountCategoryController::class, 'toggle'])->name('discount_categories.toggle');
        Route::post('/discount_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\Products\DiscountCategoryController::class, 'duplicate'])->name('discount_categories.duplicate');
        Route::resource('/discount_categories', \App\Http\Controllers\BackEnd\Products\DiscountCategoryController::class)->parameters(['discount_categories' => 'id']);
        // Products > Discounts (before the resource, so /products/discounts is not read as a product id)
        Route::get('/products/discounts', [\App\Http\Controllers\BackEnd\Products\ProductDiscountController::class, 'index'])->name('products.discounts.index');
        Route::post('/products/discounts', [\App\Http\Controllers\BackEnd\Products\ProductDiscountController::class, 'store'])->name('products.discounts.store');
        Route::put('/products/discounts/{product}', [\App\Http\Controllers\BackEnd\Products\ProductDiscountController::class, 'update'])->name('products.discounts.update');
        Route::delete('/products/discounts/{product}', [\App\Http\Controllers\BackEnd\Products\ProductDiscountController::class, 'destroy'])->name('products.discounts.destroy');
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

        //stores - stock management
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

        //purchases
        Route::get('/purchases/paid', [PurchaseController::class, 'paid'])->name('purchases.paid');
        Route::get('/purchases/partial', [PurchaseController::class, 'partial'])->name('purchases.partial');
        Route::get('/purchases/unpaid', [PurchaseController::class, 'unpaid'])->name('purchases.unpaid');
        Route::any('/purchases/purchases_records/filter', [PurchaseController::class, 'search_purchases'])->name('purchases.search');
        Route::resource('purchases', PurchaseController::class);

        //barcode
        Route::get('/products/barcodes/product_bar_codes_list', [BarcodeController::class, 'product_bar_codes_list'])->name('products.product_bar_codes_list');

        Route::resource('general_settings', GeneralSettingController::class);
        // Route::resource('general_settings', GeneralSettingController::class);
        Route::get('/settings/activate_modules', [GeneralSettingController::class, 'activate_modules'])
            ->middleware('role:Admin|Super Admin')
            ->name('settings.activate_modules');
        Route::post('/settings/activate_modules/store', [GeneralSettingController::class, 'store_activated_modules'])
            ->middleware('role:Admin|Super Admin')
            ->name('settings.store_activated_modules');

        //suppliers
        Route::resource('/suppliers', 'App\Http\Controllers\BackEnd\Suppliers\SupplierController');
        Route::post('/suppliers/store-ajax', [SupplierController::class, 'storeAjax'])->name('suppliers.store-ajax');
        Route::any('/suppliers/supplier_records/filter', [SupplierController::class, 'search_suppliers'])->name('suppliers.search');

        Route::resource('/agents', 'App\Http\Controllers\BackEnd\Agents\AgentController');
        Route::get('/print_agent_report/{id}', 'App\Http\Controllers\BackEnd\Agents\AgentController@print_agent_report')->name('agent.print_agent_report');
        Route::resource('/jobs', 'App\Http\Controllers\BackEnd\Jobs\JobController');
        Route::get('/clients/ajax-search', [ClientController::class, 'ajaxSearch'])->name('clients.ajax-search')->middleware('permission:search-clients-records');
        Route::resource('/clients', 'App\Http\Controllers\BackEnd\Clients\ClientController');
        Route::post('/clients/store-ajax', [ClientController::class, 'storeAjax'])->name('clients.store-ajax');
        Route::any('/clients/client_records/filter', [ClientController::class, 'search_clients'])->name('clients.search');

        Route::resource('staff_positions', StaffPositionController::class);

        //payment methods
        Route::resource('payment_methods', PaymentMethodController::class);
        Route::post('/payment_methods/store-ajax', [PaymentMethodController::class, 'storeAjax'])->name('payment_methods.store-ajax');

        //project categories
        Route::resource('project_categories', ProjectCategoryController::class);

        //projects
        Route::get('projects/analytics/dashboard', [ProjectDashboardController::class, 'projects_dashboard'])->name('projects.dashboard');
        Route::get('projects/mine', [ProjectController::class, 'my_projects'])->name('projects.mine');
        Route::resource('projects', ProjectController::class);
        Route::resource('project_task_categories', ProjectTaskCategoryController::class);
        Route::patch('project_tasks/{project_task}/status', [ProjectTaskController::class, 'update_status'])->name('project_tasks.update_status');
        Route::resource('project_tasks', ProjectTaskController::class);
        Route::resource('statuses', \App\Http\Controllers\BackEnd\Projects\StatusController::class);
        Route::resource('project_expenses', ProjectExpenseController::class);
        Route::resource('project_expense_categories', ProjectExpenseCategoryController::class);
        Route::resource('project_payment_deposits', ProjectPaymentDepositController::class);

        // districts
        Route::resource('/districts', 'App\Http\Controllers\BackEnd\Districts\DistrictController');
        Route::get('/trashed_districts', 'App\Http\Controllers\BackEnd\Districts\DistrictController@trashed_districts')->name('districts.trashed');
        Route::post('/trashed_districts/{id}/restore', 'App\Http\Controllers\BackEnd\Districts\DistrictController@restore_trashed_districts')->name('districts.restore');
        // counties
        Route::resource('/counties', 'App\Http\Controllers\BackEnd\Counties\CountyController');
        Route::get('/trashed_counties', 'App\Http\Controllers\BackEnd\Counties\CountyController@trashed_counties')->name('counties.trashed');
        Route::post('/trashed_counties/{id}/restore', 'App\Http\Controllers\BackEnd\Counties\CountyController@restore_trashed_counties')->name('counties.restore');
        
        // subcounties
        Route::resource('/sub_counties', 'App\Http\Controllers\BackEnd\SubCounties\SubCountyController');
        Route::get('/trashed_sub_counties', 'App\Http\Controllers\BackEnd\SubCounties\SubCountyController@trashed_sub_counties')->name('sub_counties.trashed');
        Route::post('/trashed_sub_counties/{id}/restore', 'App\Http\Controllers\BackEnd\SubCounties\SubCountyController@restore_trashed_sub_counties')->name('sub_counties.restore');
        // parishes
        Route::resource('/parishes', 'App\Http\Controllers\BackEnd\Parishes\ParishController');
        Route::get('/trashed_parishes', 'App\Http\Controllers\BackEnd\Parishes\ParishController@trashed_parishes')->name('parishes.trashed');
        Route::post('/trashed_parishes/{id}/restore', 'App\Http\Controllers\BackEnd\Parishes\ParishController@restore_trashed_parishes')->name('parishes.restore');
        // villages
        // Route::resource('/villages', 'App\Http\Controllers\BackEnd\Villages\VillageController');
        // Route::get('/trashed_villages', 'App\Http\Controllers\BackEnd\Villages\VillageController@trashed_villages')->name('villages.trashed');
        // Route::post('/trashed_villages/{id}/restore', 'App\Http\Controllers\BackEnd\Village\VillageController@restore_trashed_parishes')->name('villages.restore');

        //payments
        Route::resource('payments', App\Http\Controllers\BackEnd\Payments\PaymentsController::class);
        Route::get('/rave/callback', [PaymentsController::class, 'callback'])->name('callback');

        // roles and permissions
        Route::resource('roles', App\Http\Controllers\RoleController::class);
        Route::resource('users', App\Http\Controllers\UserController::class);

        // project staff payment budgets
        Route::resource('project_staff_payment_budgets', ProjectStaffPaymentBudgetController::class);
        Route::resource('project_staff_payments', ProjectStaffPaymentController::class);
        // website management modules (route names keep the cms. prefix)
        Route::name('cms.')->group(base_path('routes/cms.php'));

});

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
// Logout
Route::get('/logout', function () {
    Auth::logout();
    return Redirect::to('login');
});
