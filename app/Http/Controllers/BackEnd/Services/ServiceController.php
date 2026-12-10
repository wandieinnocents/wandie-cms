<?php

namespace App\Http\Controllers\BackEnd\Services;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Service::class;

    protected string $viewPath = 'backend.pages_backend.services';

    protected string $routeBase = 'cms.services';

    protected string $label = 'Service';

    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:services');
        $this->middleware('permission:service-list', ['only' => ['index']]);
        $this->middleware('permission:service-show', ['only' => ['show']]);
        $this->middleware('permission:service-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:service-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:service-delete', ['only' => ['destroy']]);
        $this->middleware('permission:service-restore|service-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:service-restore', ['only' => ['restore']]);
        $this->middleware('permission:service-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Service::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'slug', 'summary'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.services.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.services.create', [
            'record' => null,
            'serviceCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(ServiceRequest $request)
    {
        $id = null;

        $data = $request->validated();

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/services', []);

        $record = new Service;
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.services.index')->with('messagesave', 'Service created successfully.');
    }

    public function show($id)
    {
        $record = Service::query()->with('category')->findOrFail($id);

        return view('backend.pages_backend.services.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Service::findOrFail($id);

        return view('backend.pages_backend.services.edit', [
            'record' => $record,
            'serviceCategories' => $this->categoryOptions($record->service_category_id),
        ]);
    }

    public function update(ServiceRequest $request, $id)
    {
        $record = Service::findOrFail($id);

        $data = $request->validated();

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/services', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.services.index')->with('messageupdate', 'Service updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
            'is_featured' => false,
        ], 'Service duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Service::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.services.index')->with('messagedelete', 'Service moved to trash.');
    }

    /** Active categories, plus the service's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return ServiceCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
