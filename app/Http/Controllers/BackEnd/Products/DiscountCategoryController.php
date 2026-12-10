<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\DiscountCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DiscountCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = DiscountCategory::class;
    protected string $viewPath = 'backend.pages_backend.discount_categories';
    protected string $routeBase = 'discount_categories';
    protected string $label = 'Discount Category';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('permission:discount-category-list', ['only' => ['index']]);
        $this->middleware('permission:discount-category-show', ['only' => ['show']]);
        $this->middleware('permission:discount-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:discount-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:discount-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:discount-category-restore|discount-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:discount-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:discount-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = DiscountCategory::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['name', 'slug'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.discount_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.discount_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:discount_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new DiscountCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('discount_categories.index')->with('messagesave', 'Discount Category created successfully.');
    }

    public function show($id)
    {
        $record = DiscountCategory::findOrFail($id);

        return view('backend.pages_backend.discount_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = DiscountCategory::findOrFail($id);

        return view('backend.pages_backend.discount_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = DiscountCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:discount_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('discount_categories.index')->with('messageupdate', 'Discount Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Discount category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = DiscountCategory::findOrFail($id);
        if ($record->products()->exists()) {
            return back()->with('messagedelete_error', 'This category is still used by product discounts.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('discount_categories.index')->with('messagedelete', 'Discount Category moved to trash.');
    }
}
