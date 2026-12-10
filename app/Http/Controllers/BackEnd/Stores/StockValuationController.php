<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Services\Stock\StockValuationService;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class StockValuationController extends Controller
{
    use RequiresPermissions;

    protected $stockValuationService;

    public function __construct(StockValuationService $stockValuationService)
    {
        $this->requirePermissions([
            'view-stock-valuation' => ['index', 'print'],
        ]);

        $this->stockValuationService = $stockValuationService;
    }

    /**
     * Display stock valuation report.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $branches = Branch::all();
        $parent_categories = ParentProductCategory::all();
        $categories = ProductCategory::all();
        $brands = Brand::all();

        $valuationData = $this->stockValuationService->calculateValuation($request);

        $data = [
            'valuationData' => $valuationData,
            'branches' => $branches,
            'parent_categories' => $parent_categories,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => [
                'branch_id' => $request->branch_id,
                'parent_category_id' => $request->parent_category_id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'group_by' => $request->group_by ?? 'none',
            ],
            'totalValue' => $valuationData->sum('total_value'),
        ];

        return view('backend.pages_backend.stores.stock_valuation.index', $data);
    }

    public function print(Request $request)
    {
        $valuationData = $this->stockValuationService->calculateValuation($request);
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name.' '.Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');
        $totalValue = $valuationData->sum('total_value');

        $data = [
            'valuationData' => $valuationData,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
            'totalValue' => $totalValue,
            'filters' => [
                'branch_id' => $request->branch_id,
                'parent_category_id' => $request->parent_category_id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'group_by' => $request->group_by ?? 'none',
            ],
        ];

        // render pdf
        $pdf_report = new DomPDF;
        $html = view('backend.pages_backend.stores.stock_valuation.print', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'landscape');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);

        return $pdf_report->stream('Stock Valuation Report - '.Carbon::now()->format('d-m-Y').'.pdf', ['Attachment' => false]);
    }
}
