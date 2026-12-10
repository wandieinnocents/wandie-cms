<?php

namespace App\Services\Admin\Inventory;

use App\Models\Product;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Products\ProductDiscountService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Products > Discounts: the products that have a discount. A record is the product;
 * create puts a discount on a product (product_id), delete takes it off.
 * ?filter[status]=running|scheduled|ended, ?filter[category]=<discount category id>.
 */
class ProductDiscountRecordService extends AdminRecordService
{
    protected string $key = 'product-discounts';

    protected string $model = Product::class;

    protected string $permission = 'product';

    protected array $permissions = ['list' => 'product-list', 'show' => 'product-list', 'create' => 'product-edit', 'edit' => 'product-edit', 'delete' => 'product-edit'];

    protected ?int $moduleId = 10;

    protected array $with = ['discountCategory:id,name'];

    protected array $filters = ['category' => 'discount_category_id', 'status' => 'status'];

    protected array $search = ['product_name', 'product_code'];

    protected array $sort = ['product_name' => 'asc'];

    protected array $sortable = ['id', 'product_name', 'discount_starts_at', 'discount_ends_at'];

    public function query(): Builder
    {
        return Product::query()->withDiscount();
    }

    public function store(Request $request, User $user): Model
    {
        $discounts = app(ProductDiscountService::class);
        $product = Product::find($request->input('product_id')) ?? new Product;

        $data = Validator::make($request->all(), [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
        ] + $discounts->rules($product, $request->all()))->validate();

        return $discounts->save(Product::findOrFail($data['product_id']), $request->all(), $user->id);
    }

    /** A partial update keeps the discount fields not sent. */
    public function fillMissing(Model $record, Request $request): void
    {
        $current = collect($record->only(['discount_category_id', 'discount_type', 'discount_value', 'discount_starts_at', 'discount_ends_at']))
            ->map(fn ($value) => $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value)
            ->all();

        $request->merge(array_diff_key($current, $request->all()));
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProductDiscountService::class)->save($record, $request->all(), $user->id);
    }

    public function remove(Model $record, User $user): void
    {
        app(ProductDiscountService::class)->clear($record, $user->id);
    }

    protected function filter(Builder $query, string $name, string $value): void
    {
        if ($name !== 'status') {
            parent::filter($query, $name, $value);

            return;
        }

        $today = now()->toDateString();
        match ($value) {
            'running' => $query->discountRunning(),
            'scheduled' => $query->whereDate('discount_starts_at', '>', $today),
            'ended' => $query->whereDate('discount_ends_at', '<', $today),
            default => null,
        };
    }
}
