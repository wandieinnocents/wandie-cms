<?php

namespace App\Http\Controllers\BackEnd\Gallery;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Photos (Photo Gallery): one photo per item, filed in an album (a Photo Gallery album,
 * stored as a gallery category). The photo is kept in cover_image.
 */
class GalleryAlbumController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = GalleryAlbum::class;
    protected string $viewPath = 'backend.pages_backend.gallery';
    protected string $routeBase = 'cms.gallery';
    protected string $label = 'Photo';
    protected array $uploadFields = ['cover_image'];

    public function __construct()
    {
        $this->middleware('module.active:gallery');
        $this->middleware('permission:gallery-list', ['only' => ['index']]);
        $this->middleware('permission:gallery-show', ['only' => ['show']]);
        $this->middleware('permission:gallery-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:gallery-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:gallery-delete', ['only' => ['destroy']]);
        $this->middleware('permission:gallery-restore|gallery-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:gallery-restore', ['only' => ['restore']]);
        $this->middleware('permission:gallery-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = GalleryAlbum::query()
            ->with('galleryCategory')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'description'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                    $inner->orWhereHas('galleryCategory', fn ($category) => $category->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('gallery_category_id', $request->integer('category')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $galleryCategories = GalleryCategory::query()->orderBy('name')->get(['id', 'name']);

        return view('backend.pages_backend.gallery.index', compact('records', 'search', 'galleryCategories'));
    }

    public function create()
    {
        return view('backend.pages_backend.gallery.create', [
            'record' => null,
            'galleryCategories' => GalleryCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cover_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'title' => ['required', 'string', 'max:255'],
            'gallery_category_id' => ['required', 'integer', 'exists:gallery_categories,id'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'gallery_category_id' => 'album',
            'cover_image' => 'photo',
            'title' => 'caption',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/gallery', []);

        $record = new GalleryAlbum();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.gallery.index')->with('messagesave', 'Photo added successfully.');
    }

    public function show($id)
    {
        $record = GalleryAlbum::query()->with('galleryCategory')->findOrFail($id);

        return view('backend.pages_backend.gallery.show', get_defined_vars());
    }

    public function edit($id)
    {
        $record = GalleryAlbum::findOrFail($id);

        return view('backend.pages_backend.gallery.edit', [
            'record' => $record,
            'galleryCategories' => GalleryCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = GalleryAlbum::findOrFail($id);

        $data = $request->validate([
            // Leave the photo empty to keep the current one.
            'cover_image' => [$record->cover_image ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'title' => ['required', 'string', 'max:255'],
            'gallery_category_id' => ['required', 'integer', 'exists:gallery_categories,id'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'gallery_category_id' => 'album',
            'cover_image' => 'photo',
            'title' => 'caption',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($data['title'] !== $record->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $record->id);
        }
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/gallery', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.gallery.index')->with('messageupdate', 'Photo updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Photo duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = GalleryAlbum::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.gallery.index')->with('messagedelete', 'Photo moved to trash.');
    }

    /** A free slug from the caption (photos only need one for the table's unique key). */
    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'photo';
        $slug = $base;
        for ($n = 2; GalleryAlbum::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $n++) {
            $slug = $base.'-'.$n;
        }

        return $slug;
    }
}
