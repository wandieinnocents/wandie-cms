<?php

namespace App\Services\Admin\Inventory;

use App\Models\Product;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Products\ProductService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Products and stock levels. */
class ProductRecordService extends AdminRecordService
{
    protected string $key = 'products';

    protected string $model = Product::class;

    protected string $permission = 'product';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'view-inactive-products', 'restore' => 'restore-inactive-products', 'force-delete' => 'product-delete'];

    protected ?int $moduleId = 10;

    protected array $with = ['brand:id,brand_name', 'unit:id,unit_name', 'product_category:id,product_category_name', 'branch:id,branch_name'];

    protected array $detail = ['supplier:id,supplier_name', 'parent_product_category:id,parent_product_category_name', 'product_sub_category:id,product_sub_category_name', 'product_variants', 'product_prices'];

    protected array $filters = ['status' => 'product_status', 'type' => 'product_type', 'brand' => 'brand_id', 'category' => 'product_category_id', 'branch' => 'branch_id', 'supplier' => 'supplier_id', 'stock' => 'product_stock_quantity'];

    protected array $search = ['product_name', 'product_code'];

    protected array $sortable = ['id', 'product_name', 'product_selling_price', 'product_stock_quantity', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ProductService::class)->create_product($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProductService::class)->edit_product($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProductService::class)->soft_delete_product($record->getKey());
    }

    /** Also ?filter[stock]=low (at or below the alert level) or out. */
    protected function filter(Builder $query, string $name, string $value): void
    {
        if ($name === 'stock') {
            $value === 'out'
                ? $query->where('product_stock_quantity', '<=', 0)
                : $query->where('product_stock_quantity', '>', 0)->whereColumn('product_stock_quantity', '<=', 'product_stock_alert');

            return;
        }

        parent::filter($query, $name, $value);
    }
}
