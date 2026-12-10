<?php

namespace App\Http\Controllers\BackEnd\Suppliers;
use App\Models\Country;
use App\Models\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\File;
use App\Services\Suppliers\SupplierService;
use Carbon\Carbon;



class SupplierController extends Controller
{
    protected $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->supplierService = $supplierService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $suppliers = Supplier::orderBy('created_at', 'desc')->get();
        $user_ids = $suppliers->pluck('created_by')->merge($suppliers->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return view('backend.pages_backend.suppliers.index', compact('suppliers','users_array'));
    }

    //search suppliers
    public function search_suppliers(Request $request){
        $query = Supplier::query();
        $searched_data_string = null;

        if (isset($request['supplier_name']) && !empty($request['supplier_name'])) {
            $query->where('supplier_name', 'like', '%' . $request['supplier_name'] . '%');
            $searched_data_string = "Showing suppliers 🚀 with name like " . $request['supplier_name'];
            
        } elseif (!empty($request['dates'])) {
            switch ($request['dates']) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    $searched_data_string = "Showing  records of all suppliers 🚀 registered today ";
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', Carbon::yesterday());
                    $searched_data_string = "Showing  records of all suppliers 🚀 registered yesterday ";
                    break;
                case 'custom_date':
                    if (!empty($request['custom_date'])) {
                        $query->whereDate('created_at', $request['custom_date']);
                        $searched_data_string = "Showing  records of all suppliers 🚀 registered on  " . long_date($request['custom_date'] );
                    }
                    break;
                case 'custom_date_range':
                    if (!empty($request['start_date']) && !empty($request['end_date'])) {
                        $query->whereBetween('created_at', [$request['start_date'], $request['end_date']]);
                        $searched_data_string = "Showing  records of all suppliers  🚀 registered between " . long_date($request['start_date']) . " and " . long_date($request['end_date']  );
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
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::orderBy('country_name', 'asc')->get();
//        dd($countries);

        return view('backend.pages_backend.suppliers.create',compact('countries'));




    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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
        $supplier = Supplier::findOrFail($id);
        $countries = Country::orderBy('country_name', 'asc')->get();
//        dd($supplier);

        return view('backend.pages_backend.suppliers.edit',compact('supplier','countries'));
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
        // dd($request->all());
        // validate data fields
        $validatedData = $request->validate([

            'supplier_code' => 'nullable',
            'supplier_name' => 'required',
            'supplier_email' => 'nullable',
            'supplier_phone' => 'nullable',
            'supplier_address' => 'nullable',
            'supplier_city' => 'nullable',
            'supplier_country' => 'nullable',
            'supplier_organization' => 'nullable',
            'supplier_status' => 'nullable',
            'supplier_description' => 'nullable',
            'supplier_website_url' => 'nullable',
            'updated_by' => 'nullable',
            'supplier_image' => 'nullable|mimes:jpeg,jpg,png',


        ]);

        // create Supplier
        $supplier =  Supplier::findOrFail($id);
        $supplier->supplier_name      =  $request->supplier_name;
        $supplier->supplier_email     = $request->supplier_email;
        $supplier->supplier_phone     = $request->supplier_phone;
        $supplier->supplier_address     = $request->supplier_address;
        $supplier->supplier_city     = $request->supplier_city;
        $supplier->supplier_country     = $request->supplier_country;
        $supplier->supplier_organization     = $request->supplier_organization;
        $supplier->supplier_status     = $request->supplier_status;
        $supplier->supplier_description     = $request->supplier_description;
        $supplier->supplier_website_url     = $request->supplier_website_url;
        $supplier->created_by     =  $request->created_by;
        $supplier->updated_by     =  Auth::user()->id;

        // supplier_image
        if($request->hasfile('supplier_image')){
            $file               = $request->file('supplier_image');
            $extension          = $file->getClientOriginalExtension();  //get image extension
            $filename           = time() . '.' .$extension;
            $file->move(public_upload_path('supplier_images'),$filename);
            $supplier->supplier_image   = public_upload_url('supplier_images', $filename);
        }


        // save
        //dd($supplier);
        $supplier->save();

        // generate supplier code
        $supplier_unique_id = $supplier->id;
        $supplier_code = Supplier::find($supplier_unique_id);
        $supplier_code->supplier_code = 'SPL-'.$supplier_unique_id;
        $supplier_code->save();

        return redirect()->route('suppliers.index')->with('messageupdate', 'Supplier updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('messagedelete', 'Supplier deleted successfully!');

    }
}
