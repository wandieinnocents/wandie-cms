<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\ParentProductCategory;
use App\Models\ProductCategory;
use App\Services\Products\ProductCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ProductCategoryController extends Controller
{
    use RequiresPermissions;

    protected $productCategoryService;

    public function __construct(ProductCategoryService $productCategoryService)
    {
        $this->requirePermissions([
            'product-category-list' => ['index'],
            'product-category-create' => ['create', 'store', 'storeAjax'],
            'product-category-show' => ['show'],
            'product-category-edit' => ['edit', 'update'],
            'product-category-delete' => ['destroy', 'force_delete_pcategory'],
            'view-inactive-product-categories' => ['inactive_product_categories'],
            'restore-inactive-product-categories' => ['restore_inactive_pcategory'],
        ]);

        $this->productCategoryService = $productCategoryService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $product_categories = $this->productCategoryService->get_all_product_categories();

        return view('backend.pages_backend.product_categories.index', compact('product_categories'));
    }

    public function inactive_product_categories()
    {
        $product_categories = $this->productCategoryService->inactive_product_categories();

        return view('backend.pages_backend.product_categories.inactive_product_categories', compact('product_categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $parent_product_categories = ParentProductCategory::all();

        return view('backend.pages_backend.product_categories.create', compact('parent_product_categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $product_category = $this->productCategoryService->create_product_category($request);

        // Next step: its sub categories (optional), with this category already chosen.
        if (Auth::user()->can('product-sub-category-create')) {
            return redirect()->route('product_sub_categories.create', ['product_category_id' => $product_category->id])
                ->with('messagesave', 'Category "'.$product_category->product_category_name.'" created. Now add its sub categories, or skip this step.');
        }

        return redirect()->route('product_categories.index')->with('messagesave', ' Category created successfully.');
    }

    /**
     * Store a product category via the quick-add modal and return it as JSON
     * so the caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $product_category = $this->productCategoryService->create_product_category($request);

        return response()->json([
            'success' => true,
            'product_category' => [
                'id' => $product_category->id,
                'name' => $product_category->product_category_name,
                'parent_product_category_id' => $product_category->parent_product_category_id,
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
        $product_category = ProductCategory::findOrFail($id);
        $parent_product_categories = ParentProductCategory::all();

        return view('backend.pages_backend.product_categories.edit', compact('parent_product_categories', 'product_category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $product_category = $this->productCategoryService->edit_product_category($request, $id);

        return redirect()->route('product_categories.index')->with('messagesave', ' Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $product_category = $this->productCategoryService->delete_product_category($id);

        return redirect()->route('product_categories.index')->with('messagedelete', ' Category deleted successfully.');
    }

    public function force_delete_pcategory($id)
    {
        $product_category = $this->productCategoryService->force_delete_pcategory($id);

        return redirect()->route('product_categories.index')->with('messagedelete', ' Category Permanently deleted successfully.');
    }

    public function restore_inactive_pcategory($id)
    {
        $product_category = $this->productCategoryService->restore_inactive_pcategory($id);

        return redirect()->route('product_categories.index')->with('messagerestore', ' Category restored successfully.');
    }
}
