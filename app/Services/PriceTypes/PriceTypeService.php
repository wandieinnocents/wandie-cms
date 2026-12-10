<?php

namespace App\Services\PriceTypes;

use Illuminate\Http\Request;
use App\Models\PriceType;
use Illuminate\Support\Facades\Auth;

class PriceTypeService {

    //get all price types
    public function get_all_price_types(){
        $price_types = PriceType::orderBy('created_at','desc')
        ->get();
        return  $price_types;
    }

    //store price type
    public function create_price_type(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|string|unique:price_types,name|max:255',
            'status' => 'nullable',
        ]);

        $price_type = new PriceType();
        $price_type->name    = $request->name;
        $price_type->status     = $request->status;
        $price_type->created_by     =  Auth::user()->id;

        $price_type->save();
        return $price_type;
    }

    //edit_price_type
    public function edit_price_type(Request $request,$id){
        $validatedData = $request->validate([
            'name' => 'required|string|unique:price_types,name,' . $id . '|max:255',
            'status' => 'nullable',
        ]);

        $price_type = PriceType::findOrFail($id);
        $price_type->name    = $request->name;
        $price_type->status     = $request->status;
        $price_type->updated_by     =  Auth::user()->id;

        $price_type->save();
        return $price_type;
    }

    //delete price type
    public function delete_price_type($id){
        $price_type = PriceType::findOrFail($id);
        $price_type->delete();
        return $price_type;
    }

}
