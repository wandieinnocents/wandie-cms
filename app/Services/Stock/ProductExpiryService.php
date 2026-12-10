<?php

namespace App\Services\Stock;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/** Products with an expiry date, soonest first (Stores > Product Expiry). */
class ProductExpiryService
{
    /** Filters: parent_category_id, category_id, brand_id. */
    public function getExpiringProducts(Request $request): Collection
    {
        $query = Product::whereNotNull('product_expiry_date')
            ->where('product_type', 'product') // only products, not services
            ->where('product_status', '1')
            ->with(['product_category', 'parent_product_category', 'brand', 'supplier', 'product_variants.size', 'product_variants.color']);

        foreach (['parent_category_id' => 'parent_product_category_id', 'category_id' => 'product_category_id', 'brand_id' => 'brand_id'] as $input => $column) {
            if ($request->filled($input)) {
                $query->where($column, $request->input($input));
            }
        }

        $today = now()->startOfDay();

        return $query->orderBy('product_expiry_date')->get()->map(function (Product $product) use ($today) {
            // Positive: days left; negative: days since it expired.
            $product->days_until_expiry = (int) $today->diffInDays(Carbon::parse($product->product_expiry_date)->startOfDay(), false);
            $product->is_expired = $product->days_until_expiry < 0;
            $product->is_expiring_soon = $product->days_until_expiry >= 0 && $product->days_until_expiry <= 30;
            $product->calculated_stock = $product->hasVariants()
                ? $product->product_variants->sum('stock_quantity')
                : ($product->product_stock_quantity ?? 0);

            return $product;
        });
    }
}
