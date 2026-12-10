<?php

namespace App\Http\Controllers\BackEnd\Videos;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Video::class;
    protected string $viewPath = 'backend.pages_backend.videos';
    protected string $routeBase = 'cms.videos';
    protected string $label = 'Video';
    protected array $uploadFields = ['thumbnail'];

    public function __construct()
    {
        $this->middleware('module.active:videos');
        $this->middleware('permission:video-list', ['only' => ['index']]);
        $this->middleware('permission:video-show', ['only' => ['show']]);
        $this->middleware('permission:video-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:video-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:video-delete', ['only' => ['destroy']]);
        $this->middleware('permission:video-restore|video-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:video-restore', ['only' => ['restore']]);
        $this->middleware('permission:video-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Video::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'description'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                    $inner->orWhereHas('category', fn ($category) => $category->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.videos.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.videos.create', [
            'record' => null,
            'videoCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'video_url' => ['required', new \App\Rules\WebAddress, 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'video_category_id' => ['required', 'integer', 'exists:video_categories,id,deleted_at,NULL'],
            'is_featured' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/videos', []);

        $record = new Video();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.videos.index')->with('messagesave', 'Video created successfully.');
    }

    public function show($id)
    {
        $record = Video::query()->with('category')->findOrFail($id);

        return view('backend.pages_backend.videos.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Video::findOrFail($id);

        return view('backend.pages_backend.videos.edit', [
            'record' => $record,
            'videoCategories' => $this->categoryOptions($record->video_category_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Video::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'video_url' => ['required', new \App\Rules\WebAddress, 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'video_category_id' => ['required', 'integer', 'exists:video_categories,id,deleted_at,NULL'],
            'is_featured' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/videos', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.videos.index')->with('messageupdate', 'Video updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
            'is_featured' => false,
        ], 'Video duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Video::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.videos.index')->with('messagedelete', 'Video moved to trash.');
    }

    /** Active categories, plus the record's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return VideoCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
