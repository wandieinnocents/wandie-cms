<?php

namespace App\Services\Admin\Inventory;

use App\Models\ParentProductCategory;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Products\ParentProductCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Top-level product categories. */
class ParentProductCategoryRecordService extends AdminRecordService
{
    protected string $key = 'parent-product-categories';

    protected string $model = ParentProductCategory::class;

    protected string $permission = 'parent-product-category';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'view-inactive-parent-product-categories', 'restore' => 'restore-inactive-parent-product-category', 'force-delete' => 'parent-product-category-delete'];

    protected ?int $moduleId = 10;

    protected array $filters = ['status' => 'parent_product_category_status'];

    protected array $search = ['parent_product_category_name', 'parent_product_category_code'];

    protected array $sortable = ['id', 'parent_product_category_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ParentProductCategoryService::class)->create_parent_product_category($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ParentProductCategoryService::class)->edit_product_category($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ParentProductCategoryService::class)->delete_parent_product_category($record->getKey());
    }
}
