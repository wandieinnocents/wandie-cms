<?php

namespace App\Services\Stock;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;

class StockValuationService
{
    /**
     * Calculate stock valuation
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function calculateValuation(Request $request)
    {
        $query = Product::with([
            'branch',
            'brand',
            'parent_product_category',
            'product_category',
            'product_variants'
        ]);

        // Filter by branch
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by parent category
        if ($request->filled('parent_category_id')) {
            $query->where('parent_product_category_id', $request->parent_category_id);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('product_category_id', $request->category_id);
        }

        // Filter by brand
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        $products = $query->orderBy('product_name', 'asc')->get();
        $valuationData = collect();

        foreach ($products as $product) {
            if ($product->hasVariants()) {
                // Calculate value for each variant
                foreach ($product->product_variants as $variant) {
                    $stockQuantity = $variant->stock_quantity ?? 0;
                    $costPrice = $variant->cost_price ?? 0;
                    $totalValue = $stockQuantity * $costPrice;

                    $valuationData->push([
                        'product_id' => $product->id,
                        'product_code' => $product->product_code,
                        'product_name' => $product->product_name,
                        'variant_id' => $variant->id,
                        'variant_info' => $this->getVariantInfo($variant),
                        'branch_name' => $product->branch->branch_name ?? 'N/A',
                        'category_name' => $product->product_category->product_category_name ?? 'N/A',
                        'parent_category_name' => $product->parent_product_category->parent_product_category_name ?? 'N/A',
                        'brand_name' => $product->brand->brand_name ?? 'N/A',
                        'stock_quantity' => $stockQuantity,
                        'cost_price' => $costPrice,
                        'total_value' => $totalValue,
                    ]);
                }
            } else {
                // Calculate value for product without variants
                $stockQuantity = $product->product_stock_quantity ?? 0;
                $costPrice = $product->product_cost_price ?? 0;
                $totalValue = $stockQuantity * $costPrice;

                $valuationData->push([
                    'product_id' => $product->id,
                    'product_code' => $product->product_code,
                    'product_name' => $product->product_name,
                    'variant_id' => null,
                    'variant_info' => null,
                    'branch_name' => $product->branch->branch_name ?? 'N/A',
                    'category_name' => $product->product_category->product_category_name ?? 'N/A',
                    'parent_category_name' => $product->parent_product_category->parent_product_category_name ?? 'N/A',
                    'brand_name' => $product->brand->brand_name ?? 'N/A',
                    'stock_quantity' => $stockQuantity,
                    'cost_price' => $costPrice,
                    'total_value' => $totalValue,
                ]);
            }
        }

        return $valuationData;
    }

    /**
     * Get variant information string
     */
    private function getVariantInfo($variant)
    {
        $parts = [];
        if ($variant->size) {
            $parts[] = 'Size: ' . $variant->size->size_name;
        }
        if ($variant->color) {
            $parts[] = 'Color: ' . $variant->color->color_name;
        }
        return !empty($parts) ? implode(', ', $parts) : 'N/A';
    }
}

