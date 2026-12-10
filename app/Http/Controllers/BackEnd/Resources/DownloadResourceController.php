<?php

namespace App\Http\Controllers\BackEnd\Resources;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\DownloadResource;
use App\Models\ResourceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DownloadResourceController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = DownloadResource::class;
    protected string $viewPath = 'backend.pages_backend.resources';
    protected string $routeBase = 'cms.resources';
    protected string $label = 'Resource';
    protected array $uploadFields = ['featured_image', 'file'];

    public function __construct()
    {
        $this->middleware('module.active:resources');
        $this->middleware('permission:resource-list', ['only' => ['index']]);
        $this->middleware('permission:resource-show', ['only' => ['show', 'download']]);
        $this->middleware('permission:resource-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:resource-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:resource-delete', ['only' => ['destroy']]);
        $this->middleware('permission:resource-restore|resource-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:resource-restore', ['only' => ['restore']]);
        $this->middleware('permission:resource-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = DownloadResource::query()
            ->with('resourceCategory')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhereHas('resourceCategory', fn ($category) => $category->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('resource_category_id', $request->integer('category')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $resourceCategories = ResourceCategory::query()->orderBy('name')->get(['id', 'name']);

        return view('backend.pages_backend.resources.index', compact('records', 'search', 'resourceCategories'));
    }

    public function create()
    {
        return view('backend.pages_backend.resources.create', [
            'record' => null,
            'resourceCategories' => ResourceCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data = $this->withFileDetails($request, $data);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/resources', []);

        $record = new DownloadResource();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.resources.index')->with('messagesave', 'Resource created successfully.');
    }

    public function show($id)
    {
        $record = DownloadResource::query()->with('resourceCategory')->findOrFail($id);

        return view('backend.pages_backend.resources.show', compact('record'));
    }

    public function edit($id)
    {
        $record = DownloadResource::findOrFail($id);

        return view('backend.pages_backend.resources.edit', [
            'record' => $record,
            'resourceCategories' => ResourceCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = DownloadResource::findOrFail($id);

        $data = $this->validated($request, false);
        $data = $this->withFileDetails($request, $data);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/resources', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.resources.index')->with('messageupdate', 'Resource updated successfully.');
    }

    /**
     * Sends the resource's file as an attachment named after its title.
     * Admin downloads are not added to the public download count.
     */
    public function download($id)
    {
        $record = DownloadResource::findOrFail($id);

        $path = ltrim((string) parse_url((string) $record->file, PHP_URL_PATH), '/');
        $source = $path !== '' ? realpath(public_path($path)) : false;
        $root = realpath(public_path('uploads'));

        abort_unless($source && $root && str_starts_with($source, $root.DIRECTORY_SEPARATOR) && is_file($source), 404);

        $extension = pathinfo($source, PATHINFO_EXTENSION);
        $name = (Str::slug((string) $record->title) ?: 'resource-'.$record->id).($extension !== '' ? '.'.$extension : '');

        return response()->download($source, $name);
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
            'download_count' => 0,
        ], 'Resource duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = DownloadResource::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.resources.index')->with('messagedelete', 'Resource moved to trash.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'resource_category_id' => ['required', 'integer', 'exists:resource_categories,id'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'file' => [$creating ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,jpg,jpeg,png,webp', 'max:20480'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'resource_category_id' => 'category',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function withFileDetails(Request $request, array $data): array
    {
        if ($request->hasFile('file')) {
            $data['file_type'] = strtolower((string) $request->file('file')->extension());
            $data['file_size'] = $request->file('file')->getSize();
        }

        return $data;
    }
}
