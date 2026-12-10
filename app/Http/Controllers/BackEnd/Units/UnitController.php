<?php

namespace App\Http\Controllers\BackEnd\Units;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Services\Units\UnitService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UnitController extends Controller
{
    use RequiresPermissions;

    protected $unitService;

    public function __construct(UnitService $unitService)
    {
        $this->requirePermissions([
            'unit-list' => ['index'],
            'unit-create' => ['create', 'store', 'storeAjax'],
            'unit-show' => ['show'],
            'unit-edit' => ['edit', 'update'],
            'unit-delete' => ['destroy'],
            'unit-inactive' => ['inactive_units'],
            'unit-permanently-delete' => ['force_delete_unit'],
            'unit-restore' => ['restore_inactive_unit'],
        ]);

        $this->unitService = $unitService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $units = $this->unitService->get_all_units();

        return view('backend.pages_backend.units.index', compact('units'));
    }

    public function inactive_units()
    {
        $units = $this->unitService->get_inactive_units();

        return view('backend.pages_backend.units.inactive_units', compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.units.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $unit = $this->unitService->create_unit($request);

        return redirect()->route('units.index')->with('message_save', 'Unit created successfully!');
    }

    /**
     * Store a unit via the quick-add modal and return it as JSON so the
     * caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $unit = $this->unitService->create_unit($request);

        return response()->json([
            'success' => true,
            'unit' => [
                'id' => $unit->id,
                'unit_name' => $unit->unit_name,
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
        $unit = Unit::findOrFail($id);

        return view('backend.pages_backend.units.edit', compact('unit'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $unit = $this->unitService->edit_unit($request, $id);

        return redirect()->route('units.index')->with('messageupdate', 'Unit Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $unit = $this->unitService->delete_unit($id);

        return redirect()->route('units.index')->with('messagedelete', 'Unit Deleted successfully!');
    }

    public function force_delete_unit($id)
    {
        $unit = $this->unitService->force_delete_unit($id);

        return redirect()->route('units.index')->with('messagedelete', 'Unit permanently deleted successfully.');
    }

    public function restore_inactive_unit($id)
    {
        $branch = $this->unitService->restore_inactive_unit($id);

        return redirect()->route('units.index')->with('messageupdate', 'Unit restored successfully.');
    }
}
