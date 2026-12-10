<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Stock\StockByBranchService;
use App\Models\Branch;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Models\Brand;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class StockByBranchController extends Controller
{
    protected $stockByBranchService;

    public function __construct(StockByBranchService $stockByBranchService)
    {
        $this->stockByBranchService = $stockByBranchService;
    }

    /**
     * Display stock by branch report.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $branches = Branch::all();
        $parent_categories = ParentProductCategory::all();
        $categories = ProductCategory::all();
        $brands = Brand::all();

        $stockData = $this->stockByBranchService->getStockByBranch($request);

        $data = [
            'stockData' => $stockData,
            'branches' => $branches,
            'parent_categories' => $parent_categories,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => [
                'parent_category_id' => $request->parent_category_id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
            ],
            'branchTotals' => $this->stockByBranchService->getBranchTotals($stockData),
        ];

        return view('backend.pages_backend.stores.stock_by_branch.index', $data);
    }

    public function print(Request $request)
    {
        $branches = Branch::all();
        $stockData = $this->stockByBranchService->getStockByBranch($request);
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name . " " . Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');
        $branchTotals = $this->stockByBranchService->getBranchTotals($stockData);

        $data = [
            'stockData' => $stockData,
            'branches' => $branches,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
            'branchTotals' => $branchTotals,
            'filters' => [
                'parent_category_id' => $request->parent_category_id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
            ]
        ];

        //render pdf
        $pdf_report = new DomPDF();
        $html = view('backend.pages_backend.stores.stock_by_branch.print', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'landscape');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);
        return $pdf_report->stream('Stock by Branch Report - ' . Carbon::now()->format('d-m-Y') . '.pdf', array('Attachment' => false));
    }
}

