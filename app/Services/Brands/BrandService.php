<?php
namespace App\Services\Brands;
use Illuminate\Http\Request;
use App\Helpers\ApiResponseHelper;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;


class BrandService {

    //get all brands
    public function get_all_brands(){
        $brands = Brand::orderBy('created_at','desc')
        ->get();
        return  $brands;
    }

     //inactive branches
     public function get_inactive_brands(){
        $inactive_brands = Brand::onlyTrashed()->get();
        return  $inactive_brands;
    }

    //create branch
    public function create_brand(Request $request){
        // validate data fields
        $validatedData = $request->validate([
            'brand_code' => 'nullable',
            'brand_name' => 'required|string|unique:brands,brand_name|max:255',
            'brand_register_date' => 'nullable',
            'brand_status' => 'nullable',
            'brand_description' => 'nullable',
            'brand_image' => 'nullable|mimes:jpg,png,svg',
        ]);

        // create brand
        $brand = new Brand();
        $brand->brand_name    = $request->brand_name;
        $brand->brand_register_date    = $request->brand_register_date;
        $brand->brand_status         = $request->brand_status;
        $brand->brand_description    = $request->brand_description;
        $brand->created_by     =  Auth::user()->id;
        //$brand->updated_by     =  Auth::user()->id;

        // brand_image
        if($request->hasfile('brand_image')){
            $file               = $request->file('brand_image');
            $extension          = $file->getClientOriginalExtension();  //get image extension
            $filename           = time() . '.' .$extension;
            $file->move(public_upload_path('brand_images'),$filename);
            $brand->brand_image   = public_upload_url('brand_images', $filename);
        }

        // save brand
        $brand->save();

        // generate brand code
        $brand_unique_id = $brand->id;
        $brand_code = Brand::find($brand_unique_id);
        $brand_code->brand_code = 'BRD-'.$brand_unique_id;

        $brand_code->save();

        return $brand;
    }

    //update brand
    public function edit_brand(Request $request, $id){
        // validate data fields
        $validatedData = $request->validate([
            'brand_code' => 'nullable',
            'brand_name' => 'required|string|unique:brands,brand_name,' . $id . '|max:255',
            'brand_register_date' => 'nullable',
            'brand_status' => 'nullable',
            'brand_description' => 'nullable',
            'brand_image' => 'nullable|mimes:jpg,png,svg',
        ]);

        // create brand
        $brand = Brand::findOrFail($id);
        $brand->brand_name    = $request->brand_name;
        $brand->brand_register_date    = $request->brand_register_date;
        $brand->brand_status         = $request->brand_status;
        $brand->brand_description    = $request->brand_description;
        $brand->created_by     =  Auth::user()->id;
        $brand->updated_by     =  Auth::user()->id;

        // brand_image
        if($request->hasfile('brand_image')){
            $file               = $request->file('brand_image');
            $extension          = $file->getClientOriginalExtension();  //get image extension
            $filename           = time() . '.' .$extension;
            $file->move(public_upload_path('brand_images'),$filename);
            $brand->brand_image   = public_upload_url('brand_images', $filename);
        }

        // save brand
        $brand->save();

        // generate brand code
        $brand_unique_id = $brand->id;
        $brand_code = Brand::find($brand_unique_id);
        $brand_code->brand_code = 'BRD-'.$brand_unique_id;
        $brand_code->save();
        return $brand;
    }

    //delete brand
    public function delete_brand($id){
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return $brand;
    }

     //restore trashed branch
     public function restore_inactive_brand($id){
        $brand = Brand::onlyTrashed()->find($id);
        $brand->restore();
        return $brand;
    }

    //force delete branch
    public function force_delete_brand($id){
        $brand = Brand::onlyTrashed()->find($id);
        $brand->forceDelete();
        return $brand;
    }

    


}

?>