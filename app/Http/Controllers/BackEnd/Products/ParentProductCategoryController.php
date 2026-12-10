<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\ParentProductCategory;
use App\Services\Products\ParentProductCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ParentProductCategoryController extends Controller
{
    use RequiresPermissions;

    public function __construct(ParentProductCategoryService $parentProductCategoryService)
    {
        $this->requirePermissions([
            'parent-product-category-list' => ['index'],
            'parent-product-category-create' => ['create', 'store', 'storeAjax'],
            'parent-product-category-show' => ['show'],
            'parent-product-category-edit' => ['edit', 'update'],
            'parent-product-category-delete' => ['destroy', 'force_delete_ppcategory'],
            'view-inactive-parent-product-categories' => ['inactive_parent_product_categories'],
            'restore-inactive-parent-product-category' => ['restore_inactive_ppcategory'],
        ]);

        $this->parentProductCategoryService = $parentProductCategoryService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $parent_product_categories = $this->parentProductCategoryService->get_all_parent_product_categories();

        return view('backend.pages_backend.parent_product_categories.index', compact('parent_product_categories'));

    }

    public function inactive_parent_product_categories()
    {
        $parent_product_categories = $this->parentProductCategoryService->get_inactive_parent_product_categories();

        return view('backend.pages_backend.parent_product_categories.inactive_parent_product_categories', compact('parent_product_categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.parent_product_categories.create');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        $parent_product_category = $this->parentProductCategoryService->create_parent_product_category($request);

        return redirect()->route('parent_product_categories.index')->with('messagesave', 'Parent Category created successfully.');

    }

    /**
     * Store a parent product category via the quick-add modal and return it as
     * JSON so the caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $parent_product_category = $this->parentProductCategoryService->create_parent_product_category($request);

        return response()->json([
            'success' => true,
            'parent_product_category' => [
                'id' => $parent_product_category->id,
                'name' => $parent_product_category->parent_product_category_name,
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
        $parent_product_category = ParentProductCategory::findOrFail($id);

        return view('backend.pages_backend.parent_product_categories.edit', compact('parent_product_category'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $parent_product_category = $this->parentProductCategoryService->edit_product_category($request, $id);

        return redirect()->route('parent_product_categories.index')->with('messagesave', 'Parent Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $parent_product_category = $this->parentProductCategoryService->delete_parent_product_category($id);

        return redirect()->route('parent_product_categories.index')->with('messagedelete', 'Parent Category deleted successfully.');
    }

    public function force_delete_ppcategory($id)
    {
        $parent_product_category = $this->parentProductCategoryService->force_delete_ppcategory($id);

        return redirect()->route('parent_product_categories.index')->with('messagedelete', 'Parent Category permanently deleted successfully.');
    }

    public function restore_inactive_ppcategory($id)
    {
        $parent_product_category = ParentProductCategory::onlyTrashed()->find($id);
        $parent_product_category->restore();

        return redirect()->route('parent_product_categories.index')->with('messagesave', 'Parent Category restored successfully.');
    }
}
