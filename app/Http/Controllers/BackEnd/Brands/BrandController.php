<?php

namespace App\Http\Controllers\BackEnd\Brands;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Services\Brands\BrandService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BrandController extends Controller
{
    use RequiresPermissions;

    protected $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->requirePermissions([
            'brand-list' => ['index'],
            'brand-create' => ['create', 'store', 'storeAjax'],
            'brand-show' => ['show'],
            'brand-edit' => ['edit', 'update'],
            'brand-delete' => ['destroy', 'force_delete_brand'],
            'brands-inactive' => ['inactive_brands'],
            'restore-inactive-brand' => ['restore_inactive_brand'],
        ]);

        $this->brandService = $brandService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $brands = $this->brandService->get_all_brands();

        return view('backend.pages_backend.brands.index', compact('brands'));

    }

    public function inactive_brands()
    {
        $brands = $this->brandService->get_inactive_brands();

        return view('backend.pages_backend.brands.inactive_brands', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $now = Carbon::today()->toDateString();
        $data = [
            'now' => $now,
        ];

        return view('backend.pages_backend.brands.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $brand = $this->brandService->create_brand($request);

        return redirect()->route('brands.index')->with('messagesave', 'Brand has been added successfully.');
    }

    /**
     * Store a brand via the quick-add modal and return it as JSON so the
     * caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $brand = $this->brandService->create_brand($request);

        return response()->json([
            'success' => true,
            'brand' => [
                'id' => $brand->id,
                'brand_name' => $brand->brand_name,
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
        $brand = Brand::findOrFail($id);

        return view('backend.pages_backend.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $brand = $this->brandService->edit_brand($request, $id);

        return redirect()->route('brands.index')->with('messageupdate', 'Brand has been added successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $brand = $this->brandService->delete_brand($id);

        return redirect()->route('brands.index')->with('messagedelete', 'Brand deleted successfully.');
    }

    public function force_delete_brand($id)
    {
        $brand = $this->brandService->force_delete_brand($id);

        return redirect()->route('brands.index')->with('messagedelete', 'Brand  permanently deleted successfully.');
    }

    public function restore_inactive_brand($id)
    {
        $brand = $this->brandService->restore_inactive_brand($id);

        return redirect()->route('brands.index')->with('messageupdate', 'Brand has been restored successfully.');
    }
}
