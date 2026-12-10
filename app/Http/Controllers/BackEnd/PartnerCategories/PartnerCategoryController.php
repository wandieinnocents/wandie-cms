<?php

namespace App\Http\Controllers\BackEnd\PartnerCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\PartnerCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PartnerCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = PartnerCategory::class;
    protected string $viewPath = 'backend.pages_backend.partner_categories';
    protected string $routeBase = 'cms.partner_categories';
    protected string $label = 'Partner Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:partner_categories');
        $this->middleware('permission:partner-category-list', ['only' => ['index']]);
        $this->middleware('permission:partner-category-show', ['only' => ['show']]);
        $this->middleware('permission:partner-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:partner-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:partner-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:partner-category-restore|partner-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:partner-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:partner-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = PartnerCategory::query()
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

        return view('backend.pages_backend.partner_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.partner_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:partner_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/partner_categories', []);

        $record = new PartnerCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.partner_categories.index')->with('messagesave', 'Partner Category created successfully.');
    }

    public function show($id)
    {
        $record = PartnerCategory::findOrFail($id);

        return view('backend.pages_backend.partner_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = PartnerCategory::findOrFail($id);

        return view('backend.pages_backend.partner_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = PartnerCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:partner_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/partner_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.partner_categories.index')->with('messageupdate', 'Partner Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Partner category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = PartnerCategory::findOrFail($id);
        if ($record->partners()->exists()) {
            return back()->with('messagedelete_error', 'This category still has partners.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.partner_categories.index')->with('messagedelete', 'Partner Category moved to trash.');
    }
}
