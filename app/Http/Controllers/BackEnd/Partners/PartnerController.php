<?php

namespace App\Http\Controllers\BackEnd\Partners;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Partner::class;
    protected string $viewPath = 'backend.pages_backend.partners';
    protected string $routeBase = 'cms.partners';
    protected string $label = 'Partner';
    protected array $uploadFields = ['logo'];

    public function __construct()
    {
        $this->middleware('module.active:partners');
        $this->middleware('permission:partner-list', ['only' => ['index']]);
        $this->middleware('permission:partner-show', ['only' => ['show']]);
        $this->middleware('permission:partner-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:partner-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:partner-delete', ['only' => ['destroy']]);
        $this->middleware('permission:partner-restore|partner-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:partner-restore', ['only' => ['restore']]);
        $this->middleware('permission:partner-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Partner::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['name', 'partner_type'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.partners.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.partners.create', [
            'record' => null,
            'partnerCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'partner_category_id' => ['required', 'integer', 'exists:partner_categories,id,deleted_at,NULL'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'website_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'partner_type' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/partners', []);

        $record = new Partner();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.partners.index')->with('messagesave', 'Partner created successfully.');
    }

    public function show($id)
    {
        $record = Partner::query()->with('category')->findOrFail($id);

        return view('backend.pages_backend.partners.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Partner::findOrFail($id);

        return view('backend.pages_backend.partners.edit', [
            'record' => $record,
            'partnerCategories' => $this->categoryOptions($record->partner_category_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Partner::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'partner_category_id' => ['required', 'integer', 'exists:partner_categories,id,deleted_at,NULL'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'website_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'partner_type' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/partners', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.partners.index')->with('messageupdate', 'Partner updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', ['is_active' => false], 'Partner duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Partner::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.partners.index')->with('messagedelete', 'Partner moved to trash.');
    }

    /** Active categories, plus the record's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return PartnerCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
