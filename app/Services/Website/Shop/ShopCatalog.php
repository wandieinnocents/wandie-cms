<?php

namespace App\Services\Website\Shop;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Str;

/**
 * The website shop's catalogue, built from Products in the admin, in the shape the
 * template's app.js expects (window.BM_CATEGORIES, BM_PRODUCTS, BM_POPULAR).
 * Only active physical products are listed; a running discount becomes the sale price.
 */
class ShopCatalog
{
    /** Category name keyword => [template icon, template category photo]. */
    private const LOOKS = [
        'cement' => ['package', 'cement'], 'concrete' => ['package', 'cement'], 'aggregate' => ['package', 'cement'],
        'brick' => ['brick', 'masonry'], 'block' => ['brick', 'masonry'], 'masonry' => ['brick', 'masonry'],
        'roof' => ['roof', 'roofing'], 'timber' => ['layers', 'timber'], 'board' => ['layers', 'timber'], 'wood' => ['layers', 'timber'],
        'plumb' => ['droplet', 'plumbing'], 'pipe' => ['droplet', 'plumbing'], 'electr' => ['zap', 'electrical'],
        'paint' => ['paint', 'paints'], 'finish' => ['paint', 'paints'], 'tile' => ['paint', 'paints'],
        'tool' => ['hammer', 'tools'], 'safety' => ['hammer', 'tools'], 'hardware' => ['hammer', 'tools'],
    ];

    private ?array $payload = null;

    public function payload(): array
    {
        if ($this->payload !== null) {
            return $this->payload;
        }

        try {
            $products = Product::query()
                ->with(['product_category', 'unit'])
                ->where('product_status', 1)
                ->where(fn ($q) => $q->whereNull('product_type')->orWhere('product_type', '!=', 'service'))
                ->whereNotNull('product_selling_price')
                ->orderBy('product_category_id')
                ->orderBy('product_name')
                ->get();
        } catch (\Throwable $e) {
            return $this->payload = ['categories' => [], 'products' => [], 'popular' => []];
        }

        $categories = ProductCategory::query()
            ->with('parent_product_category')
            ->whereIn('id', $products->pluck('product_category_id')->filter()->unique())
            ->orderBy('product_category_name')
            ->get()
            ->map(function (ProductCategory $category) use ($products) {
                [$icon, $photo] = $this->look((string) $category->product_category_name);
                $names = $products->where('product_category_id', $category->id)->pluck('product_name');

                return [
                    'id' => $category->id,
                    'slug' => $this->slug($category),
                    'name' => trim((string) $category->product_category_name),
                    'icon' => $icon,
                    // Uploaded category image, else its parent category's, else the template photo.
                    'image' => ($uploaded = $category->product_category_image ?: $category->parent_product_category?->parent_product_category_image)
                        ? asset($uploaded)
                        : ($photo ? frontend_asset('img/categories/'.$photo.'.jpg') : null),
                    'blurb' => $names->take(3)->implode(', ').($names->count() > 3 ? ' and more' : ''),
                ];
            })
            ->values();

        $slugs = $categories->pluck('slug', 'id');

        $items = $products->map(function (Product $product) use ($slugs, $products) {
            $running = $product->discountIsRunning() && $product->discount_amount > 0;
            $image = $product->product_image ? json_decode($product->product_image, true) : null;
            $related = $products->where('product_category_id', $product->product_category_id)
                ->where('id', '!=', $product->id)->take(4)->map(fn ($p) => 'p'.$p->id)->values();

            return array_filter([
                'id' => 'p'.$product->id,
                'cat' => $slugs[$product->product_category_id] ?? 'other',
                'name' => $product->product_name,
                'unit' => $product->unit->unit_name ?? 'each',
                'price' => $product->effective_price,
                'oldPrice' => $running ? (int) $product->product_selling_price : null,
                'badge' => $running ? ($product->discount_type === 'percent' ? '-'.(int) $product->discount_value.'%' : 'Save '.number_format($product->discount_amount)) : null,
                'featured' => $running ?: null,
                'inStock' => (int) $product->total_stock_quantity > 0,
                'image' => is_string($image) && $image !== '' ? $image : null,
                'desc' => $product->product_description ? Str::limit(strip_tags($product->product_description), 220) : null,
                'related' => $related->all() ?: null,
            ], fn ($value) => $value !== null);
        })->values();

        // Home page "popular" row: discounted items first, then the best stocked.
        $popular = $products->sortByDesc(fn (Product $p) => [$p->discountIsRunning() ? 1 : 0, (int) $p->product_stock_quantity])
            ->take(8)->map(fn ($p) => 'p'.$p->id)->values();

        return $this->payload = [
            'categories' => $categories->map(fn ($c) => collect($c)->except('id')->all())->all(),
            'products' => $items->all(),
            'popular' => $popular->all(),
        ];
    }

    private function slug(ProductCategory $category): string
    {
        return Str::slug((string) $category->product_category_name) ?: 'category-'.$category->id;
    }

    /** A template icon and category photo that fit the category's name. */
    private function look(string $name): array
    {
        $name = Str::lower($name);
        foreach (self::LOOKS as $keyword => $look) {
            if (str_contains($name, $keyword)) {
                return $look;
            }
        }

        return ['grid', null];
    }
}
