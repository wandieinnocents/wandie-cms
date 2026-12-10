<?php

namespace App\Http\Controllers\BackEnd\ServiceCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServiceCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = ServiceCategory::class;
    protected string $viewPath = 'backend.pages_backend.service_categories';
    protected string $routeBase = 'cms.service_categories';
    protected string $label = 'Service Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:service_categories');
        $this->middleware('permission:service-category-list', ['only' => ['index']]);
        $this->middleware('permission:service-category-show', ['only' => ['show']]);
        $this->middleware('permission:service-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:service-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:service-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:service-category-restore|service-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:service-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:service-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = ServiceCategory::query()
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

        return view('backend.pages_backend.service_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.service_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:service_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/service_categories', []);

        $record = new ServiceCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.service_categories.index')->with('messagesave', 'Service Category created successfully.');
    }

    public function show($id)
    {
        $record = ServiceCategory::findOrFail($id);

        return view('backend.pages_backend.service_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = ServiceCategory::findOrFail($id);

        return view('backend.pages_backend.service_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = ServiceCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:service_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/service_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.service_categories.index')->with('messageupdate', 'Service Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Service category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = ServiceCategory::findOrFail($id);
        if ($record->services()->exists()) {
            return back()->with('messagedelete_error', 'This category still has services.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.service_categories.index')->with('messagedelete', 'Service Category moved to trash.');
    }
}
