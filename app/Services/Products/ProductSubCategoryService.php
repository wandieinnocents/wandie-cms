<?php

namespace App\Services\Products;

use App\Models\ProductSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductSubCategoryService
{
    private const IMAGE_RULES = 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:4096';

    public function get_all_product_sub_categories()
    {
        return ProductSubCategory::with('product_category.parent_product_category')->withCount('products')->get();
    }

    public function inactive_product_sub_categories()
    {
        return ProductSubCategory::onlyTrashed()->with('product_category')->withCount('products')->get();
    }

    public function create_product_sub_category(Request $request): ProductSubCategory
    {
        $this->validate($request);

        $sub = new ProductSubCategory();
        $this->fill($request, $sub);
        $sub->created_by = Auth::id();
        $this->save_image($request, $sub);
        $sub->save();

        $sub->product_sub_category_code = 'PSC-'.$sub->id;
        $sub->save();

        return $sub;
    }

    public function edit_product_sub_category(Request $request, $id): ProductSubCategory
    {
        $sub = ProductSubCategory::findOrFail($id);
        $this->validate($request, $sub->id);

        $this->fill($request, $sub);
        $sub->updated_by = Auth::id();
        if ($request->boolean('remove_product_sub_category_image') && ! $request->hasFile('product_sub_category_image')) {
            delete_public_upload($sub->product_sub_category_image);
            $sub->product_sub_category_image = null;
        }
        $this->save_image($request, $sub);
        $sub->product_sub_category_code = 'PSC-'.$sub->id;
        $sub->save();

        return $sub;
    }

    public function delete_product_sub_category($id)
    {
        $sub = ProductSubCategory::findOrFail($id);
        // Products still using it keep pointing at it; the list only offers Delete when none do.
        abort_if($sub->products()->exists(), 422, 'This sub category is still used by products.');
        $sub->delete();

        return $sub;
    }

    public function restore_inactive_pscategory($id)
    {
        $sub = ProductSubCategory::onlyTrashed()->findOrFail($id);
        $sub->restore();

        return $sub;
    }

    public function force_delete_pscategory($id)
    {
        $sub = ProductSubCategory::onlyTrashed()->findOrFail($id);
        abort_if($sub->products()->withTrashed()->exists(), 422, 'This sub category is still used by products.');
        $sub->forceDelete();
        delete_public_upload($sub->product_sub_category_image);

        return $sub;
    }

    /** Name is unique within its category: "Nails" can exist under both Roofing and Fencing. */
    private function validate(Request $request, ?int $ignoreId = null): void
    {
        $request->validate([
            'product_category_id' => ['required', 'integer', Rule::exists('product_categories', 'id')->whereNull('deleted_at')],
            'product_sub_category_name' => [
                'required', 'string', 'max:255',
                Rule::unique('product_sub_categories', 'product_sub_category_name')
                    ->where('product_category_id', $request->input('product_category_id'))
                    ->whereNull('deleted_at')
                    ->ignore($ignoreId),
            ],
            'product_sub_category_status' => 'nullable|in:1,2',
            'product_sub_category_image' => self::IMAGE_RULES,
        ], [
            'product_sub_category_name.unique' => 'This category already has a sub category with that name.',
        ], [
            'product_category_id' => 'category',
            'product_sub_category_name' => 'sub category name',
        ]);
    }

    private function fill(Request $request, ProductSubCategory $sub): void
    {
        $sub->product_category_id = $request->product_category_id;
        $sub->product_sub_category_name = $request->product_sub_category_name;
        $sub->product_sub_category_status = $request->product_sub_category_status ?: 1;
    }

    /** Stores an uploaded image (replacing the old file) in public/uploads/product_sub_category_images. */
    private function save_image(Request $request, ProductSubCategory $sub): void
    {
        if (! $request->hasFile('product_sub_category_image')) {
            return;
        }

        $file = $request->file('product_sub_category_image');
        $filename = Str::random(32).'.'.$file->getClientOriginalExtension();
        $file->move(public_path(public_upload_path('product_sub_category_images')), $filename);

        delete_public_upload($sub->product_sub_category_image);
        $sub->product_sub_category_image = public_upload_url('product_sub_category_images', $filename);
    }
}
