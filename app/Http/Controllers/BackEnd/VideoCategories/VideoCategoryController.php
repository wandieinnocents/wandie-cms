<?php

namespace App\Http\Controllers\BackEnd\VideoCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\VideoCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VideoCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = VideoCategory::class;
    protected string $viewPath = 'backend.pages_backend.video_categories';
    protected string $routeBase = 'cms.video_categories';
    protected string $label = 'Video Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:video_categories');
        $this->middleware('permission:video-category-list', ['only' => ['index']]);
        $this->middleware('permission:video-category-show', ['only' => ['show']]);
        $this->middleware('permission:video-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:video-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:video-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:video-category-restore|video-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:video-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:video-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = VideoCategory::query()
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

        return view('backend.pages_backend.video_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.video_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:video_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/video_categories', []);

        $record = new VideoCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.video_categories.index')->with('messagesave', 'Video Category created successfully.');
    }

    public function show($id)
    {
        $record = VideoCategory::findOrFail($id);

        return view('backend.pages_backend.video_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = VideoCategory::findOrFail($id);

        return view('backend.pages_backend.video_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = VideoCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:video_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/video_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.video_categories.index')->with('messageupdate', 'Video Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Video category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = VideoCategory::findOrFail($id);
        if ($record->videos()->exists()) {
            return back()->with('messagedelete_error', 'This category still has videos.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.video_categories.index')->with('messagedelete', 'Video Category moved to trash.');
    }
}
