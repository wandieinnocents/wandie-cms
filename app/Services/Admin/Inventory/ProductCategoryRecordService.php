<?php

namespace App\Services\Admin\Inventory;

use App\Models\ProductCategory;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Products\ProductCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Product categories. */
class ProductCategoryRecordService extends AdminRecordService
{
    protected string $key = 'product-categories';

    protected string $model = ProductCategory::class;

    protected string $permission = 'product-category';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'view-inactive-product-categories', 'restore' => 'restore-inactive-product-categories', 'force-delete' => 'product-category-delete'];

    protected ?int $moduleId = 10;

    protected array $with = ['parent_product_category:id,parent_product_category_name'];

    protected array $filters = ['status' => 'product_category_status', 'parent' => 'parent_product_category_id'];

    protected array $search = ['product_category_name', 'product_category_code'];

    protected array $sortable = ['id', 'product_category_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ProductCategoryService::class)->create_product_category($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProductCategoryService::class)->edit_product_category($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProductCategoryService::class)->delete_product_category($record->getKey());
    }
}
