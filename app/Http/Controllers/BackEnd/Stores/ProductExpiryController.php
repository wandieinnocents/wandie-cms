<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\ParentProductCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\Stock\ProductExpiryService;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ProductExpiryController extends Controller
{
    use RequiresPermissions;

    public function __construct()
    {
        $this->requirePermissions([
            'view-stock-sheets|view-out-of-stock-products' => ['index', 'print'],
        ]);
    }

    /**
     * Display products by expiry date.
     *
     * @return Response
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
            ],
        ];

        return view('backend.pages_backend.stores.product_expiry.index', $data);
    }

    /**
     * Display printable version of product expiry report.
     *
     * @return Response
     */
    public function print(Request $request)
    {
        $products = $this->getExpiringProducts($request);
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name.' '.Auth::user()->last_name;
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
            ],
        ];

        // render pdf
        $pdf_report = new DomPDF;
        $html = view('backend.pages_backend.stores.product_expiry.print_pdf', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'landscape');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);

        return $pdf_report->stream('Product Expiry Report - '.Carbon::now()->format('d-m-Y').'.pdf', ['Attachment' => false]);
    }

    /**
     * Get products with expiry dates, sorted by expiry date (soonest first).
     *
     * @return Collection
     */
    private function getExpiringProducts(Request $request)
    {
        return app(ProductExpiryService::class)->getExpiringProducts($request);
    }
}
