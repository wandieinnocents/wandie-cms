<?php

/*
| Records the admin lists can duplicate (the copy icon after the view icon), keyed by
| the list's URL segment (/admin/{segment}/{id}). The website content modules have
| their own duplicate actions and are not listed here.
|
|  model       the record's model
|  permission  needed to duplicate (the module's create permission)
|  name        the field that gets " (Copy)" added
|  code        [field, prefix]: a code rebuilt from the new id, e.g. BRD-12
|  reset       values the copy starts with
|  edit        the route the copy opens in
*/

use App\Models;

return [
    'brands' => ['model' => Models\Brand::class, 'permission' => 'brand-create', 'name' => 'brand_name', 'code' => ['brand_code', 'BRD-'], 'edit' => 'brands.edit'],
    'units' => ['model' => Models\Unit::class, 'permission' => 'unit-create', 'name' => 'unit_name', 'edit' => 'units.edit'],
    'parent_product_categories' => ['model' => Models\ParentProductCategory::class, 'permission' => 'parent-product-category-create', 'name' => 'parent_product_category_name', 'code' => ['parent_product_category_code', 'PPC-'], 'edit' => 'parent_product_categories.edit'],
    'product_sub_categories' => ['model' => Models\ProductSubCategory::class, 'permission' => 'product-sub-category-create', 'name' => 'product_sub_category_name', 'code' => ['product_sub_category_code', 'PSC-'], 'edit' => 'product_sub_categories.edit'],
    'product_categories' => ['model' => Models\ProductCategory::class, 'permission' => 'product-category-create', 'name' => 'product_category_name', 'code' => ['product_category_code', 'PC-'], 'edit' => 'product_categories.edit'],
    // A copied product starts inactive with no stock: stock is counted, never copied.
    'products' => [
        'model' => Models\Product::class, 'permission' => 'product-create', 'name' => 'product_name', 'code' => ['product_code', 'PRD-'], 'edit' => 'products.edit',
        'reset' => ['product_status' => 2, 'product_stock_quantity' => 0, 'seed_key' => null],
        'files' => ['product_image' => 'product_images', 'product_image_gallery' => 'product_image_gallery'],
    ],
    'discount_categories' => ['model' => Models\DiscountCategory::class, 'permission' => 'discount-category-create', 'name' => 'name', 'edit' => 'discount_categories.edit'],
    'clients' => ['model' => Models\Client::class, 'permission' => 'client-create', 'name' => 'first_name', 'code' => ['client_code', 'CLI-'], 'edit' => 'clients.edit'],
    'suppliers' => ['model' => Models\Supplier::class, 'permission' => 'supplier-create', 'name' => 'supplier_name', 'code' => ['supplier_code', 'SPL-'], 'edit' => 'suppliers.edit'],
    'branches' => ['model' => Models\Branch::class, 'permission' => 'branch-create', 'name' => 'branch_name', 'code' => ['branch_code', 'BC-'], 'edit' => 'branches.edit'],
    'staff_positions' => ['model' => Models\StaffPosition::class, 'permission' => 'staff-position-create', 'name' => 'name', 'edit' => 'staff_positions.edit'],
    'payment_methods' => ['model' => Models\PaymentMethod::class, 'permission' => 'payment-method-create', 'name' => 'name', 'edit' => 'payment_methods.edit', 'reset' => ['status' => 0]],
    'project_categories' => ['model' => Models\ProjectCategory::class, 'permission' => 'project-category-create', 'name' => 'name', 'edit' => 'project_categories.edit'],
    'project_task_categories' => ['model' => Models\ProjectTaskCategory::class, 'permission' => 'project-task-category-create', 'name' => 'project_task_category_name', 'edit' => 'project_task_categories.edit'],
    'project_expense_categories' => ['model' => Models\ProjectExpenseCategory::class, 'permission' => 'project-expense-category-create', 'name' => 'project_expense_category_name', 'edit' => 'project_expense_categories.edit'],
    'statuses' => ['model' => Models\Status::class, 'permission' => 'project-status-manage', 'name' => 'name', 'edit' => 'statuses.edit', 'reset' => ['is_default' => false]],
    'districts' => ['model' => Models\District::class, 'permission' => 'district-create', 'name' => 'name', 'edit' => 'districts.edit'],
    'counties' => ['model' => Models\County::class, 'permission' => 'county-create', 'name' => 'county_name', 'edit' => 'counties.edit'],
    'sub_counties' => ['model' => Models\SubCounty::class, 'permission' => 'sub-county-create', 'name' => 'sub_county_name', 'edit' => 'sub_counties.edit'],
    'parishes' => ['model' => Models\Parish::class, 'permission' => 'parish-create', 'name' => 'parish_name', 'edit' => 'parishes.edit'],
];
