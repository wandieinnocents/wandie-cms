<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Controller;
use App\Models\DiscountCategory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Products > Discounts: every product with a discount in one list, where a discount
 * can be added to any product, changed or removed without opening the product form.
 */
class ProductDiscountController extends Controller
{
    public function __construct()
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
        $product->forceFill(['discount_category_id' => null, 'discount_type' => null, 'discount_value' => null, 'discount_starts_at' => null, 'discount_ends_at' => null]);
        $product->updated_by = Auth::id();
        $product->save();

        return back()->with('messagedelete', 'Discount removed from '.$product->product_name.'.');
    }

    private function save(Product $product, Request $request): void
    {
        $price = (int) $product->product_selling_price;

        $data = $request->validate([
            'discount_category_id' => ['required', 'integer', Rule::exists('discount_categories', 'id')->whereNull('deleted_at')],
            'discount_type' => ['required', Rule::in(array_keys(Product::DISCOUNT_TYPES))],
            'discount_value' => array_values(array_filter(['required', 'integer', 'min:1',
                $request->input('discount_type') === 'percent' ? 'max:100' : null,
                $request->input('discount_type') === 'fixed' && $price > 0 ? 'max:'.($price - 1) : null])),
            'discount_starts_at' => ['nullable', 'date'],
            'discount_ends_at' => ['nullable', 'date', 'after_or_equal:discount_starts_at'],
        ], [
            'discount_value.max' => $request->input('discount_type') === 'fixed'
                ? 'A fixed discount must be less than the selling price (UGX '.number_format($price).').'
                : 'A percentage discount can be at most 100.',
        ]);

        $product->forceFill([
            'discount_category_id' => (int) $data['discount_category_id'],
            'discount_type' => $data['discount_type'],
            'discount_value' => (int) $data['discount_value'],
            'discount_starts_at' => $data['discount_starts_at'] ?? null,
            'discount_ends_at' => $data['discount_ends_at'] ?? null,
        ]);
        $product->updated_by = Auth::id();
        $product->save();
    }
}
