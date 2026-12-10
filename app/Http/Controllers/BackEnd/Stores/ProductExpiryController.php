<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Branch;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Models\Brand;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProductExpiryController extends Controller
{
    /**
     * Display products by expiry date.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $branches = Branch::all(); // Branches are out of the product/stock workflow for now
        $parent_categories = ParentProductCategory::all();
        $categories = ProductCategory::all();
        $brands = Brand::all();

        $products = $this->getExpiringProducts($request);

        $data = [
            'products' => $products,
            // 'branches' => $branches,
            'parent_categories' => $parent_categories,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => [
                'branch_id' => $request->branch_id,
                'parent_category_id' => $request->parent_category_id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
            ]
        ];

        return view('backend.pages_backend.stores.product_expiry.index', $data);
    }

    /**
     * Display printable version of product expiry report.
     *
     * @return \Illuminate\Http\Response
     */
    public function print(Request $request)
    {
        $products = $this->getExpiringProducts($request);
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name . " " . Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');

        $data = [
            'products' => $products,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
            'filters' => [
                'branch_id' => $request->branch_id,
                'parent_category_id' => $request->parent_category_id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
            ]
        ];

        //render pdf
        $pdf_report = new DomPDF();
        $html = view('backend.pages_backend.stores.product_expiry.print_pdf', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'landscape');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);
        return $pdf_report->stream('Product Expiry Report - ' . Carbon::now()->format('d-m-Y') . '.pdf', array('Attachment' => false));
    }

    /**
     * Get products with expiry dates, sorted by expiry date (soonest first).
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getExpiringProducts(Request $request)
    {
        $query = Product::whereNotNull('product_expiry_date')
            ->where('product_type', 'product') // Only products, not services
            ->where('product_status', '1') // Only active products
            ->with([/* 'branch', */ 'product_category', 'parent_product_category', 'brand', 'supplier', 'product_variants.size', 'product_variants.color']);

        // Apply filters
        // Branches are out of the product/stock workflow for now:
        // if ($request->filled('branch_id')) {
        //     $query->where('branch_id', $request->branch_id);
        // }

        if ($request->filled('parent_category_id')) {
            $query->where('parent_product_category_id', $request->parent_category_id);
        }

        if ($request->filled('category_id')) {
            $query->where('product_category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Sort by expiry date (soonest first)
        $products = $query->orderBy('product_expiry_date', 'asc')->get();

        // Calculate days until expiry and stock for each product
        $products = $products->map(function ($product) {
            $product->days_until_expiry = Carbon::parse($product->product_expiry_date)->diffInDays(Carbon::now(), false);
            $product->is_expired = $product->days_until_expiry < 0;
            $product->is_expiring_soon = $product->days_until_expiry >= 0 && $product->days_until_expiry <= 30;
            
            // Calculate stock quantity
            if ($product->hasVariants()) {
                $product->calculated_stock = $product->product_variants->sum('stock_quantity');
            } else {
                $product->calculated_stock = $product->product_stock_quantity ?? 0;
            }
            
            return $product;
        });

        return $products;
    }
}
