<?php

namespace App\Http\Controllers\BackEnd\Products;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\DiscountCategory;
use App\Services\Admin\Inventory\DiscountCategoryRecordService;
use Illuminate\Http\Request;

/** Saving and deleting go through DiscountCategoryRecordService (shared with the API). */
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

    public function store(Request $request, DiscountCategoryRecordService $service)
    {
        $service->store($request, $request->user());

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

    public function update(Request $request, $id, DiscountCategoryRecordService $service)
    {
        $service->change(DiscountCategory::findOrFail($id), $request, $request->user());

        return redirect()->route('discount_categories.index')->with('messageupdate', 'Discount Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Discount category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy(Request $request, $id, DiscountCategoryRecordService $service)
    {
        $record = DiscountCategory::findOrFail($id);
        if ($service->inUse($record)) {
            return back()->with('messagedelete_error', 'This category is still used by product discounts.');
        }

        $service->remove($record, $request->user());

        return redirect()->route('discount_categories.index')->with('messagedelete', 'Discount Category moved to trash.');
    }
}
