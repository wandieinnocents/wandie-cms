<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Stock\ProductStockReconciliationService;
use App\Models\Product;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Supplier;
use App\Services\Products\ProductService;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;

class ProductStockReconciliationController extends Controller
{
    protected $stockReconciliationService;

    public function __construct(ProductStockReconciliationService $stockReconciliationService){
        $this->stockReconciliationService = $stockReconciliationService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
            $products = $this->stockReconciliationService->stock_reconciliation_products();
            return view('backend.pages_backend.product_reconciliation.index',compact('products'));
    }

    public function print()
    {
        $products = $this->stockReconciliationService->stock_reconciliation_products();
        $company_info = company_profile();
        $generated_by = Auth::user()->first_name . " " . Auth::user()->last_name;
        $generated_at = Carbon::now()->format('d-m-Y H:i:s');

        $data = [
            'products' => $products,
            'company_info' => $company_info,
            'generated_by' => $generated_by,
            'generated_at' => $generated_at,
        ];

        //render pdf
        $pdf_report = new DomPDF();
        $html = view('backend.pages_backend.product_reconciliation.print', $data)->render();
        $pdf_report = DomPDF::loadHtml($html);
        $pdf_report->setPaper('A4', 'portrait');
        $options = [
            'isPhpEnabled' => true,
            'isHtml5ParserEnabled' => true,
        ];
        DomPDF::setOptions($options);
        return $pdf_report->stream('Stock Reconciliation Report - ' . Carbon::now()->format('d-m-Y') . '.pdf', array('Attachment' => false));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parent_product_categories =  ParentProductCategory::all();
        $company_info = company_profile();
        $product_categories =  ProductCategory::all();
        $products =  Product::all();
        // $branches = Branch::all(); // Branches are out of the product/stock workflow for now
        $brands =  Brand::all();
        $units =  Unit::all();
        $suppliers =  Supplier::all();
        $todayDate = Carbon::now()->format('d-m-Y');
        $now = Carbon::today()->toDateString();

        $data = [
            'parent_product_categories' => $parent_product_categories,
            'product_categories' => $product_categories,
            'products' => $products,
            // 'branches' => $branches,
            'brands' => $brands,
            'units' => $units,
            'suppliers' => $suppliers,
            'todayDate' => $todayDate,
            'company_info' => $company_info,
            'now' => $now
        ];

        return view('backend.pages_backend.product_reconciliation.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     public function get_product_details(Request $request){
        $product = Product::find($request->product_id);
        
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        $product_stock_quantity = $product->product_stock_quantity;
        $product_selling_price = $product->product_selling_price;
        $has_variants = $product->hasVariants();
        
        $variants = [];
        $total_variant_stock = 0;
        
        if ($has_variants) {
            $product_variants = $product->product_variants()->with('size', 'color')->get();
            foreach ($product_variants as $variant) {
                $variants[] = [
                    'id' => $variant->id,
                    'size_id' => $variant->size_id,
                    'color_id' => $variant->color_id,
                    'size_name' => $variant->size ? $variant->size->size_name : null,
                    'color_name' => $variant->color ? $variant->color->color_name : null,
                    'stock_quantity' => $variant->stock_quantity,
                    'cost_price' => $variant->cost_price,
                    'selling_price' => $variant->selling_price,
                    'variant_sku' => $variant->variant_sku,
                    'display_name' => $variant->display_name,
                ];
                $total_variant_stock += $variant->stock_quantity;
            }
        }

        $price_types = [];
        if (is_price_type_enabled()) {
            $price_types = $product->product_prices()->with('priceType')->get()
                ->map(fn($pp) => ['id' => $pp->price_type_id, 'name' => $pp->priceType->name, 'price' => (float) $pp->price])
                ->values();
        }

        return response()->json([
            'success' => true,
            'product' => $product,
            'product_stock_quantity' => $product_stock_quantity,
            'product_selling_price' => $product_selling_price,
            'has_variants' => $has_variants,
            'variants' => $variants,
            'total_variant_stock' => $total_variant_stock,
            'price_types' => $price_types,
        ]);

     }
    public function store(Request $request)
    {
        $reconciliation = $this->stockReconciliationService->create_reconciliation($request);
        return redirect()->route('product_stock_reconciliation.index')->with('messagesave','Stock Reconciliation added and stock updated successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $reconciliation = $this->stockReconciliationService->delete_product_reconciliation($id);
        return redirect()->route('product_stock_reconciliation.index')->with('messagedelete','Stock Reconciliation Record deleted successfully');
    }
}
