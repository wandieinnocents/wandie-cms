<?php

namespace App\Services\Products;
use Illuminate\Http\Request;
use App\Helpers\ApiResponseHelper;
use App\Models\ParentProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ParentProductCategoryService {

    private const IMAGE_RULES = 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096';

    //get all parent product categories
    public function get_all_parent_product_categories(){
        $parent_product_categories = ParentProductCategory::orderBy('created_at','desc')
        ->get();
        return  $parent_product_categories;
    }

    //get incactive parent product categories
    public function get_inactive_parent_product_categories(){
        $inactive_parent_product_categories = ParentProductCategory::onlyTrashed()->get();
        return  $inactive_parent_product_categories;
    }

    //store parent product category
    public function create_parent_product_category(Request $request){

        $validatedData = $request->validate([
            'parent_product_category_code' => 'nullable',
            'parent_product_category_name' => 'required|string|unique:parent_product_categories,parent_product_category_name',
            'parent_product_category_status' => 'nullable',
            'parent_product_category_image' => self::IMAGE_RULES,
        ]);

        $parent_product_category = new ParentProductCategory();
        $parent_product_category->parent_product_category_name     = $request->parent_product_category_name;
        $parent_product_category->parent_product_category_status     = $request->parent_product_category_status;
        $parent_product_category->created_by     =  Auth::user()->id;
        $this->save_image($request, $parent_product_category);
        $parent_product_category->save();

        // add a unique id
        $parent_product_category_unique_id = $parent_product_category->id;
        $parent_product_category_code = ParentProductCategory::find($parent_product_category_unique_id);
        $parent_product_category_code->parent_product_category_code = 'PPC-'.$parent_product_category_unique_id;
        $parent_product_category_code->save();

        return $parent_product_category;
    }

    //edit
    public function edit_product_category(Request $request,$id){
        $validatedData = $request->validate([
            'parent_product_category_code' => 'nullable',
            'parent_product_category_name' => 'required|string|unique:parent_product_categories,parent_product_category_name,' . $id ,
            'parent_product_category_status' => 'nullable',
            'parent_product_category_image' => self::IMAGE_RULES,
        ]);


        $parent_product_category =  ParentProductCategory::findOrFail($id);
        $parent_product_category->parent_product_category_name     = $request->parent_product_category_name;
        $parent_product_category->parent_product_category_status     = $request->parent_product_category_status;
        $parent_product_category->created_by     =  Auth::user()->id;
         $parent_product_category->updated_by     =  Auth::user()->id;

        if ($request->boolean('remove_parent_product_category_image') && ! $request->hasFile('parent_product_category_image')) {
            delete_public_upload($parent_product_category->parent_product_category_image);
            $parent_product_category->parent_product_category_image = null;
        }
        $this->save_image($request, $parent_product_category);

        // save parent_product_category
        $parent_product_category->save();

        // add a unique id
        $parent_product_category_unique_id = $parent_product_category->id;
        $parent_product_category_code = ParentProductCategory::find($parent_product_category_unique_id);
        $parent_product_category_code->parent_product_category_code = 'PPC-'.$parent_product_category_unique_id;
        $parent_product_category_code->save();

        return $parent_product_category;
    }

    //soft delete
    public function delete_parent_product_category($id){
        $parent_product_category = ParentProductCategory::findOrFail($id);
        $parent_product_category->delete();
        return $parent_product_category;
    }

    //

     //restore trashed branch
     public function restore_inactive_ppcategory($id){
        $parent_product_category = ParentProductCategory::onlyTrashed()->find($id);
        $parent_product_category->restore();
        return $parent_product_category;
    }

    //force delete branch
    public function force_delete_ppcategory($id){
        $parent_product_category = ParentProductCategory::onlyTrashed()->find($id);
        $parent_product_category->forceDelete();
        delete_public_upload($parent_product_category->parent_product_category_image);
        return $parent_product_category;
    }

    /** Stores an uploaded parent category image (replacing the old file) in public/uploads/parent_product_category_images. */
    private function save_image(Request $request, ParentProductCategory $parent_product_category): void
    {
        if (! $request->hasFile('parent_product_category_image')) {
            return;
        }

        $file = $request->file('parent_product_category_image');
        $filename = Str::random(32).'.'.$file->getClientOriginalExtension();
        $file->move(public_path(public_upload_path('parent_product_category_images')), $filename);

        delete_public_upload($parent_product_category->parent_product_category_image);
        $parent_product_category->parent_product_category_image = public_upload_url('parent_product_category_images', $filename);
    }

}




?>
