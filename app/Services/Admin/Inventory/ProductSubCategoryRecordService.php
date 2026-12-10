<?php

namespace App\Services\Admin\Inventory;

use App\Models\ProductSubCategory;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Products\ProductSubCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Product sub categories. */
class ProductSubCategoryRecordService extends AdminRecordService
{
    protected string $key = 'product-sub-categories';

    protected string $model = ProductSubCategory::class;

    protected string $permission = 'product-sub-category';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'view-inactive-product-sub-categories', 'restore' => 'restore-inactive-product-sub-categories', 'force-delete' => 'product-sub-category-delete'];

    protected ?int $moduleId = 10;

    protected array $with = ['product_category:id,product_category_name'];

    protected array $filters = ['status' => 'product_sub_category_status', 'category' => 'product_category_id'];

    protected array $search = ['product_sub_category_name', 'product_sub_category_code'];

    protected array $sortable = ['id', 'product_sub_category_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ProductSubCategoryService::class)->create_product_sub_category($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProductSubCategoryService::class)->edit_product_sub_category($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProductSubCategoryService::class)->delete_product_sub_category($record->getKey());
    }
}
