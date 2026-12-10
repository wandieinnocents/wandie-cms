<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Controller;
use App\Models\DiscountCategory;
use App\Models\Product;
use App\Services\Products\ProductDiscountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Products > Discounts: every product with a discount in one list, where a discount
 * can be added to any product, changed or removed without opening the product form.
 * Validation and saving live in ProductDiscountService (shared with the API).
 */
class ProductDiscountController extends Controller
{
    public function __construct(private ProductDiscountService $discounts)
    {
        $this->middleware('permission:product-list', ['only' => ['index']]);
        $this->middleware('permission:product-edit', ['only' => ['store', 'update', 'destroy']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $status = (string) $request->input('status');
        $categoryId = (int) $request->input('category');
        $today = now()->toDateString();

        $records = Product::query()
            ->withDiscount()
            ->with(['product_category', 'unit', 'discountCategory'])
            ->when($categoryId, fn ($q) => $q->where('discount_category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->where(fn ($inner) => $inner
                ->where('product_name', 'like', '%'.$search.'%')
                ->orWhere('product_code', 'like', '%'.$search.'%')))
            ->when($status === 'running', fn ($q) => $q->discountRunning())
            ->when($status === 'scheduled', fn ($q) => $q->whereDate('discount_starts_at', '>', $today))
            ->when($status === 'ended', fn ($q) => $q->whereDate('discount_ends_at', '<', $today))
            ->orderBy('product_name')
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'all' => Product::withDiscount()->count(),
            'running' => Product::discountRunning()->count(),
        ];

        $productOptions = Product::query()
            ->where(fn ($q) => $q->whereNull('product_type')->orWhere('product_type', '!=', 'service'))
            ->whereNotNull('product_selling_price')
            ->orderBy('product_name')
            ->get(['id', 'product_name', 'product_code', 'product_selling_price', 'discount_type']);

        $discountCategories = DiscountCategory::query()->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'is_active']);

        return view('backend.pages_backend.products.discounts.index', compact('records', 'search', 'status', 'categoryId', 'counts', 'productOptions', 'discountCategories'));
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')]]);
        $product = Product::findOrFail($request->input('product_id'));
        $this->save($product, $request);

        return redirect()->route('products.discounts.index')->with('messagesave', 'Discount added to '.$product->product_name.'.');
    }

    public function update(Request $request, Product $product)
    {
        $this->save($product, $request);

        return back()->with('messageupdate', 'Discount on '.$product->product_name.' updated.');
    }

    public function destroy(Product $product)
    {
        $this->discounts->clear($product, Auth::id());

        return back()->with('messagedelete', 'Discount removed from '.$product->product_name.'.');
    }

    private function save(Product $product, Request $request): void
    {
        $this->discounts->save($product, $request->all(), Auth::id());
    }
}
