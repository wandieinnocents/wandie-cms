<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Services\Stock\StockSheetService;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class StockSheetController extends Controller
{
    use RequiresPermissions;

    protected $stockSheetService;

    public function __construct(StockSheetService $stockSheetService)
    {
        $this->requirePermissions([
            'view-stock-sheets' => ['index', 'print'],
        ]);

        $this->stockSheetService = $stockSheetService;
    }

    /**
     * Display a listing of stock sheets.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        // $branches = Branch::all(); // Branches are out of the product/stock workflow for now
        $parent_categories = ParentProductCategory::all();
        $categories = ProductCategory::all();
        $brands = Brand::all();

        $products = $this->stockSheetService->getStockSheetData($request);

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

        return view('backend.pages_backend.stores.stock_sheets.index', $data);
    }

    /**
     * Display printable version of stock sheets.
     *
     * @return Response
     */
    public function print(Request $request)
    {
        $products = $this->stockSheetService->getStockSheetData($request);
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
        $html = view('backend.pages_backend.stores.stock_sheets.print_pdf', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'landscape');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);

        return $pdf_report->stream('Stock Sheet Report - '.Carbon::now()->format('d-m-Y').'.pdf', ['Attachment' => false]);
    }
}
