<?php  

namespace App\Services\Units;
use Illuminate\Http\Request;
use App\Helpers\ApiResponseHelper;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class UnitService {
    
    //get all units
    public function get_all_units(){
        $units = Unit::orderBy('created_at','desc')
        ->get();
        return  $units;
    }

    //inactive units
    public function get_inactive_units(){
        $inactive_units = Unit::onlyTrashed()->get();
        return  $inactive_units;
    }

    //store unit
    public function create_unit(Request $request){
        $validatedData = $request->validate([
            'unit_name' => 'required|string|unique:units,unit_name|max:255',
            'unit_status' => 'nullable',
        ]);

        // create branch
        $unit = new Unit();
        $unit->unit_name    = $request->unit_name;
        $unit->unit_status     = $request->unit_status;
        $unit->created_by     =  Auth::user()->id;

        // save unit
        $unit->save();
        return $unit;
    }

    //edit_unit
    public function edit_unit(Request $request,$id){
        $validatedData = $request->validate([
            'unit_name' => 'required|string|unique:units,unit_name,' . $id . '|max:255',
            'unit_status' => 'nullable',
        ]);

        // create branch
        $unit = Unit::findOrFail($id);
        $unit->unit_name    = $request->unit_name;
        $unit->unit_status     = $request->unit_status;
        $unit->created_by     =  Auth::user()->id;
        $unit->updated_by     =  Auth::user()->id;

        // save unit
        $unit->save();
        return $unit;
    }

    //delete unit
    public function delete_unit($id){
        $unit = Unit::findOrFail($id);
        $unit->delete();
        return $unit;
    }

    
     //restore trashed branch
     public function restore_inactive_unit($id){
        $unit = Unit::onlyTrashed()->find($id);
        $unit->restore();
        return $unit;
    }

    //force delete branch
    public function force_delete_unit($id){
        $unit = Unit::onlyTrashed()->find($id);
        $unit->forceDelete();
        return $unit;
    }



}

?>