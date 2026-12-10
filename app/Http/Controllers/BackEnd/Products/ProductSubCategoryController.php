<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Services\Products\ProductSubCategoryService;
use Illuminate\Http\Request;

/** Product sub categories (Parent Category > Category > Sub Category). */
class ProductSubCategoryController extends Controller
{
    use RequiresPermissions;

    public function __construct(private ProductSubCategoryService $service)
    {
        $this->requirePermissions([
            'product-sub-category-list' => ['index'],
            'product-sub-category-create' => ['create', 'store', 'storeAjax'],
            'product-sub-category-show' => ['show'],
            'product-sub-category-edit' => ['edit', 'update'],
            'product-sub-category-delete' => ['destroy', 'force_delete_pscategory'],
            'view-inactive-product-sub-categories' => ['inactive_product_sub_categories'],
            'restore-inactive-product-sub-categories' => ['restore_inactive_pscategory'],
        ]);

    }

    private function allow(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    /** Categories for the form, each labelled with its parent ("Roofing › Iron Sheets"). */
    private function categories()
    {
        return ProductCategory::with('parent_product_category')->orderBy('product_category_name')->get();
    }

    public function index()
    {
        $this->allow('product-sub-category-list');
        $product_sub_categories = $this->service->get_all_product_sub_categories();

        return view('backend.pages_backend.product_sub_categories.index', compact('product_sub_categories'));
    }

    public function inactive_product_sub_categories()
    {
        $this->allow('view-inactive-product-sub-categories');
        $product_sub_categories = $this->service->inactive_product_sub_categories();

        return view('backend.pages_backend.product_sub_categories.inactive_product_sub_categories', compact('product_sub_categories'));
    }

    public function create(Request $request)
    {
        $this->allow('product-sub-category-create');

        return view('backend.pages_backend.product_sub_categories.create', [
            'product_categories' => $this->categories(),
            // "Add sub categories" right after saving a category opens with that category chosen.
            'selected_category_id' => $request->integer('product_category_id') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $this->allow('product-sub-category-create');
        $sub = $this->service->create_product_sub_category($request);

        if ($request->input('after_save') === 'add_another') {
            return redirect()->route('product_sub_categories.create', ['product_category_id' => $sub->product_category_id])
                ->with('messagesave', 'Sub category "'.$sub->product_sub_category_name.'" created. Add another.');
        }

        return redirect()->route('product_sub_categories.index')->with('messagesave', 'Sub category created successfully.');
    }

    /** Quick-add from the product form: returns the new sub category as JSON. */
    public function storeAjax(Request $request)
    {
        $this->allow('product-sub-category-create');
        $sub = $this->service->create_product_sub_category($request);

        return response()->json([
            'success' => true,
            'product_sub_category' => [
                'id' => $sub->id,
                'name' => $sub->product_sub_category_name,
                'product_category_id' => $sub->product_category_id,
            ],
        ]);
    }

    public function show($id)
    {
        return redirect()->route('product_sub_categories.edit', $id);
    }

    public function edit($id)
    {
        $this->allow('product-sub-category-edit');

        return view('backend.pages_backend.product_sub_categories.edit', [
            'product_sub_category' => ProductSubCategory::findOrFail($id),
            'product_categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->allow('product-sub-category-edit');
        $this->service->edit_product_sub_category($request, $id);

        return redirect()->route('product_sub_categories.index')->with('messageupdate', 'Sub category updated successfully.');
    }

    public function destroy($id)
    {
        $this->allow('product-sub-category-delete');
        $this->service->delete_product_sub_category($id);

        return redirect()->route('product_sub_categories.index')->with('messagedelete', 'Sub category moved to inactive.');
    }

    public function force_delete_pscategory($id)
    {
        $this->allow('product-sub-category-delete');
        $this->service->force_delete_pscategory($id);

        return redirect()->route('pscategory.inactive_product_sub_categories')->with('messagedelete', 'Sub category permanently deleted.');
    }

    public function restore_inactive_pscategory($id)
    {
        $this->allow('restore-inactive-product-sub-categories');
        $this->service->restore_inactive_pscategory($id);

        return redirect()->route('product_sub_categories.index')->with('messageupdate', 'Sub category restored successfully.');
    }
}
