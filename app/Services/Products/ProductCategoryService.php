<?php
namespace App\Services\Products;
use Illuminate\Http\Request;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;


class ProductCategoryService{

    private const IMAGE_RULES = 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096';

    public function get_all_product_categories(){
        $product_categories = ProductCategory::with('parent_product_category')->get();
        return $product_categories;
    }

    public function inactive_product_categories(){
        $product_categories = ProductCategory::onlyTrashed()->get();
        return $product_categories;
    }

    public function create_product_category(Request $request){
        $validatedData = $request->validate([
            'parent_product_category_id' => 'required',
            'product_category_code' => 'nullable',
            'product_category_name' => 'required|string|unique:product_categories,product_category_name',
            'product_category_status' => 'nullable',
            'product_category_image' => self::IMAGE_RULES,
        ]);

        $product_category = new ProductCategory();
        $product_category->parent_product_category_id     = $request->parent_product_category_id;
        $product_category->product_category_name     = $request->product_category_name;
        $product_category->product_category_status     = $request->product_category_status;
        $product_category->created_by     =  Auth::user()->id;
        $this->save_image($request, $product_category);

        // save parent_product_category
        $product_category->save();

        // add a unique id
        $product_category_unique_id = $product_category->id;
        $product_category_code = ProductCategory::find($product_category_unique_id);
        $product_category_code->product_category_code = 'PC-'.$product_category_unique_id;
        $product_category_code->save();

        return $product_category;
    }

    public function edit_product_category(Request $request, $id){

        $validatedData = $request->validate([
            'parent_product_category_id' => 'required',
            'product_category_code' => 'nullable',
            'product_category_name' => 'required|string|unique:product_categories,product_category_name,' . $id . '|max:255',
            'product_category_status' => 'nullable',
            'product_category_image' => self::IMAGE_RULES,
        ]);

        $product_category =  ProductCategory::findOrFail($id);
        $product_category->parent_product_category_id     = $request->parent_product_category_id;
        $product_category->product_category_name     = $request->product_category_name;
        $product_category->product_category_status     = $request->product_category_status;
        $product_category->created_by     =  Auth::user()->id;
        $product_category->updated_by     =  Auth::user()->id;

        if ($request->boolean('remove_product_category_image') && ! $request->hasFile('product_category_image')) {
            delete_public_upload($product_category->product_category_image);
            $product_category->product_category_image = null;
        }
        $this->save_image($request, $product_category);

        $product_category->save();

        // add a unique id
        $product_category_unique_id = $product_category->id;
        $product_category_code = ProductCategory::find($product_category_unique_id);
        $product_category_code->product_category_code = 'PC-'.$product_category_unique_id;
        $product_category_code->save();

        return $product_category;

    }

    public function delete_product_category($id){
        $product_category =  ProductCategory::findOrFail($id);
        $product_category->delete();
        return $product_category;
    }


     //restore trashed branch
     public function restore_inactive_pcategory($id){
        $product_category = ProductCategory::onlyTrashed()->find($id);
        $product_category->restore();
        return $product_category;
    }

    //force delete branch
    public function force_delete_pcategory($id){
        $product_category = ProductCategory::onlyTrashed()->findOrFail($id);
        abort_if($product_category->product_sub_categories()->withTrashed()->exists(), 422, 'Delete or move the sub categories of this category first.');
        $product_category->forceDelete();
        delete_public_upload($product_category->product_category_image);
        return $product_category;
    }

    /** Stores an uploaded category image (replacing the old file) in public/uploads/product_category_images. */
    private function save_image(Request $request, ProductCategory $product_category): void
    {
        if (! $request->hasFile('product_category_image')) {
            return;
        }

        $file = $request->file('product_category_image');
        $filename = Str::random(32).'.'.$file->getClientOriginalExtension();
        $file->move(public_path(public_upload_path('product_category_images')), $filename);

        delete_public_upload($product_category->product_category_image);
        $product_category->product_category_image = public_upload_url('product_category_images', $filename);
    }

}


?>
