<?php

namespace App\Services\Stock;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Branch;

class StockByBranchService
{
    /**
     * Get stock by branch data
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function getStockByBranch(Request $request)
    {
        $query = Product::with([
            'branch',
            'brand',
            'parent_product_category',
            'product_category',
            'product_variants'
        ]);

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
        $branches = Branch::all();
        $stockData = collect();

        foreach ($products as $product) {
            if ($product->hasVariants()) {
                // For products with variants, show total stock per branch
                $productBranchStock = (int)$product->product_variants->sum('stock_quantity');
                
                $row = [
                    'product_id' => $product->id,
                    'product_code' => $product->product_code,
                    'product_name' => $product->product_name,
                    'category_name' => $product->product_category->product_category_name ?? 'N/A',
                    'brand_name' => $product->brand->brand_name ?? 'N/A',
                    'has_variants' => true,
                    'variant_count' => $product->product_variants->count(),
                    'branch_stocks' => [],
                ];

                // Get stock for the product's branch
                $productBranchId = $product->branch_id;
                $row['branch_stocks'][$productBranchId] = $productBranchStock;

                // Initialize other branches with 0
                foreach ($branches as $branch) {
                    if (!isset($row['branch_stocks'][$branch->id])) {
                        $row['branch_stocks'][$branch->id] = 0;
                    }
                    // Ensure all values are integers (allow negatives for display)
                    $row['branch_stocks'][$branch->id] = (int)($row['branch_stocks'][$branch->id] ?? 0);
                }

                $stockData->push($row);
            } else {
                // For products without variants
                $row = [
                    'product_id' => $product->id,
                    'product_code' => $product->product_code,
                    'product_name' => $product->product_name,
                    'category_name' => $product->product_category->product_category_name ?? 'N/A',
                    'brand_name' => $product->brand->brand_name ?? 'N/A',
                    'has_variants' => false,
                    'variant_count' => 0,
                    'branch_stocks' => [],
                ];

                // Get stock for the product's branch
                $productBranchId = $product->branch_id;
                $stockQuantity = (int)($product->product_stock_quantity ?? 0);
                $row['branch_stocks'][$productBranchId] = $stockQuantity;

                // Initialize other branches with 0
                foreach ($branches as $branch) {
                    if (!isset($row['branch_stocks'][$branch->id])) {
                        $row['branch_stocks'][$branch->id] = 0;
                    }
                    // Ensure all values are integers (allow negatives for display)
                    $row['branch_stocks'][$branch->id] = (int)($row['branch_stocks'][$branch->id] ?? 0);
                }

                $stockData->push($row);
            }
        }

        return $stockData;
    }

    /**
     * Get branch totals
     *
     * @param \Illuminate\Support\Collection $stockData
     * @return array
     */
    public function getBranchTotals($stockData)
    {
        $branches = Branch::all();
        $totals = [];

        foreach ($branches as $branch) {
            $totals[$branch->id] = 0;
        }

        foreach ($stockData as $row) {
            foreach ($row['branch_stocks'] as $branchId => $stock) {
                if (isset($totals[$branchId])) {
                    // Ensure stock is numeric and non-negative
                    $stockValue = max(0, (int)($stock ?? 0));
                    $totals[$branchId] += $stockValue;
                }
            }
        }

        return $totals;
    }
}

