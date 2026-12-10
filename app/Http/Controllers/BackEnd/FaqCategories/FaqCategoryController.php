<?php

namespace App\Http\Controllers\BackEnd\FaqCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FaqCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = FaqCategory::class;
    protected string $viewPath = 'backend.pages_backend.faq_categories';
    protected string $routeBase = 'cms.faq_categories';
    protected string $label = 'FAQ Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:faq_categories');
        $this->middleware('permission:faq-category-list', ['only' => ['index']]);
        $this->middleware('permission:faq-category-show', ['only' => ['show']]);
        $this->middleware('permission:faq-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:faq-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:faq-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:faq-category-restore|faq-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:faq-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:faq-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = FaqCategory::query()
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

        return view('backend.pages_backend.faq_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.faq_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:faq_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/faq_categories', []);

        $record = new FaqCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.faq_categories.index')->with('messagesave', 'FAQ Category created successfully.');
    }

    public function show($id)
    {
        $record = FaqCategory::findOrFail($id);

        return view('backend.pages_backend.faq_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = FaqCategory::findOrFail($id);

        return view('backend.pages_backend.faq_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = FaqCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:faq_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/faq_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.faq_categories.index')->with('messageupdate', 'FAQ Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'FAQ category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = FaqCategory::findOrFail($id);
        if ($record->faqs()->exists()) {
            return back()->with('messagedelete_error', 'This category still has FAQs.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.faq_categories.index')->with('messagedelete', 'FAQ Category moved to trash.');
    }
}
