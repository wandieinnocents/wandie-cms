<?php

namespace App\Http\Controllers\BackEnd\Stores;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Services\Stock\StockMovementService;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    use RequiresPermissions;

    protected $stockMovementService;

    public function __construct(StockMovementService $stockMovementService)
    {
        $this->requirePermissions([
            'view-stock-movements' => ['index', 'print'],
        ]);

        $this->stockMovementService = $stockMovementService;
    }

    /**
     * Display a listing of stock movements.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $branches = Branch::all();
        $products = Product::orderBy('product_name', 'asc')->get();

        $movements = $this->stockMovementService->getStockMovements($request);

        $data = [
            'movements' => $movements,
            'branches' => $branches,
            'products' => $products,
            'filters' => [
                'branch_id' => $request->branch_id,
                'product_id' => $request->product_id,
                'movement_type' => $request->movement_type,
                'date_from' => $request->date_from,
                'date_to' => $request->date_to,
            ],
        ];

        return view('backend.pages_backend.stores.stock_movements.index', $data);
    }

    public function print(Request $request)
    {
        $movements = $this->stockMovementService->getStockMovements($request);
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name.' '.Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');

        $data = [
            'movements' => $movements,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
            'filters' => [
                'branch_id' => $request->branch_id,
                'product_id' => $request->product_id,
                'movement_type' => $request->movement_type,
                'date_from' => $request->date_from,
                'date_to' => $request->date_to,
            ],
        ];

        // render pdf
        $pdf_report = new DomPDF;
        $html = view('backend.pages_backend.stores.stock_movements.print', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'landscape');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);

        return $pdf_report->stream('Stock Movement Report - '.Carbon::now()->format('d-m-Y').'.pdf', ['Attachment' => false]);
    }
}
