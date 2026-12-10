<?php

namespace App\Http\Controllers\BackEnd\Units;
use App\Models\Unit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Units\UnitService;

class UnitController extends Controller
{
    protected $unitService;
    public function __construct(UnitService $unitService)
    {
        $this->unitService = $unitService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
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
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.pages_backend.units.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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
        $unit = Unit::findOrFail($id);
        return view('backend.pages_backend.units.edit', compact('unit'));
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
        $unit = $this->unitService->edit_unit($request, $id);
        return redirect()->route('units.index')->with('messageupdate', 'Unit Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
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
