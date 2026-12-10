<?php

namespace App\Http\Controllers\BackEnd\Purchases;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseInstallment;
use App\Models\Supplier;
use App\Services\Purchases\PurchaseService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    use RequiresPermissions;

    protected $purchaseService;

    public function __construct(PurchaseService $purchaseService)
    {
        $this->requirePermissions([
            'purchase-list' => ['index', 'paid', 'partial', 'unpaid', 'search_purchases'],
            'purchase-create' => ['create', 'store'],
            'purchase-show' => ['show'],
            'purchase-edit' => ['edit', 'update'],
            'purchase-delete' => ['destroy'],
        ]);

        $this->purchaseService = $purchaseService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $purchase_data = $this->purchaseService->get_all_purchases();

        return view('backend.pages_backend.purchases.index', $purchase_data);
    }

    /**
     * Show purchases by payment status
     */
    public function unpaid()
    {
        $purchase_data = $this->purchaseService->get_purchases_by_payment_status('unpaid');

        return view('backend.pages_backend.purchases.index', $purchase_data);
    }

    public function partial()
    {
        $purchase_data = $this->purchaseService->get_purchases_by_payment_status('partial');

        return view('backend.pages_backend.purchases.index', $purchase_data);
    }

    public function paid()
    {
        $purchase_data = $this->purchaseService->get_purchases_by_payment_status('paid');

        return view('backend.pages_backend.purchases.index', $purchase_data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $products = Product::with('product_variants.size', 'product_variants.color', 'product_prices.priceType')
            ->where('product_status', 1)
            ->get();
        $branches = Branch::all();
        $suppliers = Supplier::all();
        $now = Carbon::today()->toDateString();
        $company_info = company_profile();
        $priceTypeEnabled = is_price_type_enabled();

        return view('backend.pages_backend.purchases.create', compact(
            'products',
            'suppliers',
            'now',
            'branches',
            'company_info',
            'priceTypeEnabled'
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        try {
            $purchase = $this->purchaseService->create_purchase($request);

            return redirect()->route('purchases.index')->with('messagesave', 'Purchase recorded successfully!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('messagedelete', 'Please fix the validation errors below.');
        } catch (\Exception $e) {
            Log::error('Purchase creation error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return redirect()->back()
                ->with('messagedelete', 'Error: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $purchase = Purchase::with('supplier', 'branch', 'createdBy', 'updatedBy')->findOrFail($id);
        $company_info = company_profile();
        $products = json_decode($purchase->products, true);
        $installments = PurchaseInstallment::where('purchase_id', $purchase->id)
            ->with('createdBy', 'updatedBy')
            ->orderBy('installment_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('backend.pages_backend.purchases.show', compact('purchase', 'company_info', 'products', 'installments'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $purchase = Purchase::findOrFail($id);
        $products = Product::with('product_variants.size', 'product_variants.color', 'product_prices.priceType')
            ->where('product_status', 1)
            ->get();
        $branches = Branch::all();
        $suppliers = Supplier::all();
        $now = Carbon::today()->toDateString();
        $company_info = company_profile();
        $existing_products = isset($purchase->products) ? json_decode($purchase->products, true) : [];
        $installments = PurchaseInstallment::where('purchase_id', $purchase->id)
            ->orderBy('installment_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
        $priceTypeEnabled = is_price_type_enabled();

        return view('backend.pages_backend.purchases.edit', compact(
            'products',
            'suppliers',
            'now',
            'branches',
            'company_info',
            'purchase',
            'existing_products',
            'installments',
            'priceTypeEnabled'
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        try {
            $purchase = $this->purchaseService->update_purchase($request, $id);

            return redirect()->route('purchases.index')->with('messageupdate', 'Purchase updated successfully!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('messagedelete', 'Please fix the validation errors below.');
        } catch (\Exception $e) {
            Log::error('Purchase update error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
                'purchase_id' => $id,
            ]);

            return redirect()->back()
                ->with('messagedelete', 'Error: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        try {
            $purchase = $this->purchaseService->delete_purchase($id);

            return redirect()->back()->with('messagedelete', 'Purchase deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('messagedelete', 'Error: '.$e->getMessage());
        }
    }

    /**
     * Search purchases
     */
    public function search_purchases(Request $request)
    {
        $searched_purchases_data = $this->purchaseService->search_purchases($request->all());

        return view('backend.pages_backend.purchases.searched_purchases', $searched_purchases_data);
    }
}
