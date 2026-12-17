<?php

namespace App\Services\Website\Shop;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\Api\RecordUsers;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Products for shop pages in a separate front-end: list, one product, categories
 * and brands. Only products that can be ordered online (Product::sellableOnline()).
 * Never returns cost prices, suppliers or stock numbers.
 */
class ShopProducts
{
    /** Permission category that switches products on and off. */
    public const MODULE = 10;

    public const SORTS = ['name', '-name', 'price', '-price', 'newest'];

    public function ensureEnabled(): void
    {
        abort_unless(is_module_active(self::MODULE), 404);
    }

    /** "p12" or "12" => 12; null when it is not a product id. */
    public static function id(string $reference): ?int
    {
        return preg_match('/^p?(\d{1,18})$/', $reference, $m) ? (int) $m[1] : null;
    }

    public static function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search' => ['nullable', 'string', 'max:190'],
            'sort' => ['nullable', 'in:'.implode(',', self::SORTS)],
            'filter' => ['nullable', 'array'],
            'filter.category' => ['nullable', 'string', 'max:190'],
            'filter.brand' => ['nullable', 'integer'],
            'filter.min_price' => ['nullable', 'integer', 'min:0'],
            'filter.max_price' => ['nullable', 'integer', 'min:0'],
            'filter.on_sale' => ['nullable', 'in:0,1,true,false'],
            'filter.in_stock' => ['nullable', 'in:0,1,true,false'],
        ];
    }

    /** @param  array  $options  validated rules() */
    public function paginate(array $options): LengthAwarePaginator
    {
        $this->ensureEnabled();
        $filter = $options['filter'] ?? [];
        $on = fn (string $name) => filter_var($filter[$name] ?? false, FILTER_VALIDATE_BOOLEAN);
        [$price, $dates] = $this->priceSql();

        $query = $this->query();
        if (($filter['category'] ?? '') !== '') {
            $query->whereIn('product_category_id', $this->categoryIds($filter['category']));
        }
        if (($filter['brand'] ?? '') !== '') {
            $query->where('brand_id', $filter['brand']);
        }
        if (($filter['min_price'] ?? '') !== '') {
            $query->whereRaw("$price >= ?", [...$dates, (int) $filter['min_price']]);
        }
        if (($filter['max_price'] ?? '') !== '') {
            $query->whereRaw("$price <= ?", [...$dates, (int) $filter['max_price']]);
        }
        if ($on('on_sale')) {
            $query->discountRunning();
        }
        if ($on('in_stock')) {
            // Like stock(): the variants' stock where there are any, else the product's own.
            $query->where(fn (Builder $q) => $q
                ->whereHas('product_variants', fn (Builder $v) => $v->where('stock_quantity', '>', 0))
                ->orWhere(fn (Builder $own) => $own->whereDoesntHave('product_variants')->where('product_stock_quantity', '>', 0)));
        }
        if (($term = trim((string) ($options['search'] ?? ''))) !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(fn (Builder $q) => $q->where('product_name', 'like', $like)
                ->orWhere('product_code', 'like', $like)->orWhere('product_description', 'like', $like));
        }

        match ($options['sort'] ?? 'name') {
            '-name' => $query->orderByDesc('product_name'),
            'price' => $query->orderByRaw($price, $dates),
            '-price' => $query->orderByRaw("$price desc", $dates),
            'newest' => $query->orderByDesc('created_at'),
            default => $query->orderBy('product_name'),
        };
        $query->orderBy('id');

        return $query->paginate((int) ($options['per_page'] ?? 20), ['*'], 'page', (int) ($options['page'] ?? 1));
    }

    /** One product with its gallery and up to four others from its category. */
    public function find(string $reference): ?array
    {
        $this->ensureEnabled();
        $product = ($id = self::id($reference)) ? $this->query()->find($id) : null;
        if (! $product) {
            return null;
        }
        $related = $this->query()->where('product_category_id', $product->product_category_id)
            ->whereKeyNot($product->id)->orderBy('product_name')->limit(4)->get();

        return $this->present($product) + ['related' => $this->presentAll($related)];
    }

    /** @return list<array> categories that have products to sell */
    public function categories(): array
    {
        $this->ensureEnabled();
        $counts = Product::sellableOnline()->selectRaw('product_category_id, count(*) as total')
            ->groupBy('product_category_id')->pluck('total', 'product_category_id');
        $categories = ProductCategory::query()->with('parent_product_category')->whereIn('id', $counts->keys())->orderBy('product_category_name')->get();
        RecordUsers::loadFor($categories);

        return $categories->map(fn (ProductCategory $category) => [
            'slug' => ShopCatalog::slug($category),
            'name' => trim((string) $category->product_category_name),
            'image' => ShopCatalog::categoryImage($category),
            'products' => (int) $counts[$category->id],
            'created_by' => RecordUsers::present($category->created_by),
            'updated_by' => RecordUsers::present($category->updated_by),
        ])->all();
    }

    /** @return list<array> brands that have products to sell */
    public function brands(): array
    {
        $this->ensureEnabled();
        $counts = Product::sellableOnline()->selectRaw('brand_id, count(*) as total')->groupBy('brand_id')->pluck('total', 'brand_id');
        $brands = Brand::query()->whereIn('id', $counts->keys())->orderBy('brand_name')->get();
        RecordUsers::loadFor($brands);

        return $brands->map(fn (Brand $brand) => [
            'id' => $brand->id,
            'name' => $brand->brand_name,
            'image' => $brand->brand_image ?: null,
            'products' => (int) $counts[$brand->id],
            'created_by' => RecordUsers::present($brand->created_by),
            'updated_by' => RecordUsers::present($brand->updated_by),
        ])->all();
    }

    /** @param  iterable<Product>  $products */
    public function presentAll(iterable $products): array
    {
        RecordUsers::loadFor($products);

        return collect($products)->map(fn (Product $product) => $this->present($product))->values()->all();
    }

    public function present(Product $product): array
    {
        $category = $product->product_category;
        $price = $product->effective_price;
        $full = (int) $product->product_selling_price;

        return [
            'id' => 'p'.$product->id,
            'code' => $product->product_code,
            'name' => $product->product_name,
            'description' => $product->product_description,
            'category' => $category ? ['slug' => ShopCatalog::slug($category), 'name' => trim((string) $category->product_category_name)] : null,
            'brand' => $product->brand ? ['id' => $product->brand->id, 'name' => $product->brand->brand_name] : null,
            'unit' => $product->unit?->unit_name,
            'currency' => config('shop.currency', 'UGX'),
            'price' => $price,
            'old_price' => $full > $price ? $full : null,
            'discount' => $full > $price ? $product->discount_label : null,
            'in_stock' => self::stock($product) > 0,
            'image' => self::image($product),
            'gallery' => array_values(array_filter((array) json_decode((string) $product->product_image_gallery, true), 'is_string')),
            'created_at' => $product->created_at?->toIso8601String(),
            'updated_at' => $product->updated_at?->toIso8601String(),
            'created_by' => RecordUsers::present($product->created_by),
            'updated_by' => RecordUsers::present($product->updated_by),
        ];
    }

    public static function image(Product $product): ?string
    {
        $image = json_decode((string) $product->product_image, true);

        return is_string($image) && $image !== '' ? $image : null;
    }

    /** Sellable products by id, with what present() and the cart need. */
    public function byIds(array $ids): Collection
    {
        return $this->query()->whereIn('id', $ids)->get()->keyBy('id');
    }

    /** Units in stock (needs the sum query() adds; same figure as Product::total_stock_quantity). */
    public static function stock(Product $product): int
    {
        return (int) ($product->product_variants_sum_stock_quantity ?? $product->product_stock_quantity);
    }

    private function query(): Builder
    {
        return Product::sellableOnline()->with(['product_category', 'brand', 'unit'])->withSum('product_variants', 'stock_quantity');
    }

    /** Categories have no slug column: it is made from the name. */
    private function categoryIds(string $slug): array
    {
        return ProductCategory::query()->get(['id', 'product_category_name'])
            ->filter(fn (ProductCategory $category) => ShopCatalog::slug($category) === $slug)->modelKeys();
    }

    /** Product::effective_price in SQL, for sorting and price filters: [expression, bindings]. */
    private function priceSql(): array
    {
        $today = now()->toDateString();

        return ["(case when discount_type in ('percent', 'fixed') and discount_value > 0
            and (discount_starts_at is null or discount_starts_at <= ?) and (discount_ends_at is null or discount_ends_at >= ?)
            then product_selling_price - least(product_selling_price,
                case when discount_type = 'percent' then round(product_selling_price * least(100, discount_value) / 100) else discount_value end)
            else product_selling_price end)", [$today, $today]];
    }
}
