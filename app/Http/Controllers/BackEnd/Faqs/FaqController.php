<?php

namespace App\Http\Controllers\BackEnd\Faqs;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Faq::class;
    protected string $viewPath = 'backend.pages_backend.faqs';
    protected string $routeBase = 'cms.faqs';
    protected string $label = 'FAQ';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:faqs');
        $this->middleware('permission:faq-list', ['only' => ['index']]);
        $this->middleware('permission:faq-show', ['only' => ['show']]);
        $this->middleware('permission:faq-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:faq-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:faq-delete', ['only' => ['destroy']]);
        $this->middleware('permission:faq-restore|faq-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:faq-restore', ['only' => ['restore']]);
        $this->middleware('permission:faq-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Faq::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['question', 'answer'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.faqs.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.faqs.create', [
            'record' => null,
            'faqCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'faq_category_id' => ['required', 'integer', 'exists:faq_categories,id,deleted_at,NULL'],
            'answer' => ['required', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new Faq();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.faqs.index')->with('messagesave', 'FAQ created successfully.');
    }

    public function show($id)
    {
        $record = Faq::query()->with('category')->findOrFail($id);

        return view('backend.pages_backend.faqs.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Faq::findOrFail($id);

        return view('backend.pages_backend.faqs.edit', [
            'record' => $record,
            'faqCategories' => $this->categoryOptions($record->faq_category_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Faq::findOrFail($id);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'faq_category_id' => ['required', 'integer', 'exists:faq_categories,id,deleted_at,NULL'],
            'answer' => ['required', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.faqs.index')->with('messageupdate', 'FAQ updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'question', ['is_active' => false], 'FAQ duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Faq::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.faqs.index')->with('messagedelete', 'FAQ moved to trash.');
    }

    /** Active categories, plus the record's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return FaqCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
