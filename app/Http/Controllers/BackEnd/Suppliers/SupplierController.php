<?php

namespace App\Http\Controllers\BackEnd\Suppliers;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Supplier;
use App\Models\User;
use App\Services\Suppliers\SupplierService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupplierController extends Controller
{
    use RequiresPermissions;

    protected $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->requirePermissions([
            'supplier-list' => ['index', 'search_suppliers'],
            'supplier-create' => ['create', 'store', 'storeAjax'],
            'supplier-show' => ['show'],
            'supplier-edit' => ['edit', 'update'],
            'supplier-delete' => ['destroy'],
        ]);

        $this->supplierService = $supplierService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $suppliers = Supplier::orderBy('created_at', 'desc')->get();
        $user_ids = $suppliers->pluck('created_by')->merge($suppliers->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return view('backend.pages_backend.suppliers.index', compact('suppliers', 'users_array'));
    }

    // search suppliers
    public function search_suppliers(Request $request)
    {
        $query = Supplier::query();
        $searched_data_string = null;

        if (isset($request['supplier_name']) && ! empty($request['supplier_name'])) {
            $query->where('supplier_name', 'like', '%'.$request['supplier_name'].'%');
            $searched_data_string = 'Showing suppliers 🚀 with name like '.$request['supplier_name'];

        } elseif (! empty($request['dates'])) {
            switch ($request['dates']) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    $searched_data_string = 'Showing  records of all suppliers 🚀 registered today ';
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', Carbon::yesterday());
                    $searched_data_string = 'Showing  records of all suppliers 🚀 registered yesterday ';
                    break;
                case 'custom_date':
                    if (! empty($request['custom_date'])) {
                        $query->whereDate('created_at', $request['custom_date']);
                        $searched_data_string = 'Showing  records of all suppliers 🚀 registered on  '.long_date($request['custom_date']);
                    }
                    break;
                case 'custom_date_range':
                    if (! empty($request['start_date']) && ! empty($request['end_date'])) {
                        $query->whereBetween('created_at', [$request['start_date'], $request['end_date']]);
                        $searched_data_string = 'Showing  records of all suppliers  🚀 registered between '.long_date($request['start_date']).' and '.long_date($request['end_date']);
                    }
                    break;
            }
        }

        $suppliers_searched_all = $query->get();
        $searched_suppliers = $query->paginate(100);
        $data = [
            'searched_data_string' => $searched_data_string,
            'searched_suppliers' => $searched_suppliers,
            'searched_suppliers_count' => $suppliers_searched_all->count(),
        ];

        return view('backend.pages_backend.suppliers.searched_suppliers', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $countries = Country::orderBy('country_name', 'asc')->get();
        //        dd($countries);

        return view('backend.pages_backend.suppliers.create', compact('countries'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->supplierService->create($request);

        return redirect()->route('suppliers.index')->with('messagesave', 'Supplier created successfully!');

    }

    /**
     * Store a supplier via the quick-add modal and return it as JSON so the
     * caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $supplier = $this->supplierService->create($request);

        return response()->json([
            'success' => true,
            'supplier' => [
                'id' => $supplier->id,
                'supplier_name' => $supplier->supplier_name,
            ],
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        $countries = Country::orderBy('country_name', 'asc')->get();
        //        dd($supplier);

        return view('backend.pages_backend.suppliers.edit', compact('supplier', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        app(SupplierService::class)->update($request, $id);

        return redirect()->route('suppliers.index')->with('messageupdate', 'Supplier updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        app(SupplierService::class)->delete($id);

        return redirect()->route('suppliers.index')->with('messagedelete', 'Supplier deleted successfully!');

    }
}
