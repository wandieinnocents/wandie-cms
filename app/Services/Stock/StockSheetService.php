<?php

namespace App\Services\Stock;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;

class StockSheetService
{
    /**
     * Get stock sheet data with filtering
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStockSheetData(Request $request)
    {
        $query = Product::with([
            // 'branch', // Branches are out of the product/stock workflow for now
            'supplier',
            'brand',
            'unit',
            'parent_product_category',
            'product_category',
            'product_variants.size',
            'product_variants.color'
        ]);

        // Filter by branch (Branches are out of the product/stock workflow for now)
        // if ($request->filled('branch_id')) {
        //     $query->where('branch_id', $request->branch_id);
        // }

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

        // Add calculated stock quantity for each product
        foreach ($products as $product) {
            if ($product->hasVariants()) {
                $product->calculated_stock = $product->product_variants->sum('stock_quantity');
            } else {
                $product->calculated_stock = $product->product_stock_quantity ?? 0;
            }
        }

        return $products;
    }
}

