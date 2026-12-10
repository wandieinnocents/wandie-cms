<?php

namespace App\Http\Controllers\BackEnd\BlogCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = BlogCategory::class;
    protected string $viewPath = 'backend.pages_backend.blog_categories';
    protected string $routeBase = 'cms.blog_categories';
    protected string $label = 'Blog Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:blog_categories');
        $this->middleware('permission:blog-category-list', ['only' => ['index']]);
        $this->middleware('permission:blog-category-show', ['only' => ['show']]);
        $this->middleware('permission:blog-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:blog-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:blog-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:blog-category-restore|blog-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:blog-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:blog-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = BlogCategory::query()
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

        return view('backend.pages_backend.blog_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.blog_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blog_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/blog_categories', []);

        $record = new BlogCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.blog_categories.index')->with('messagesave', 'Blog Category created successfully.');
    }

    public function show($id)
    {
        $record = BlogCategory::findOrFail($id);

        return view('backend.pages_backend.blog_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = BlogCategory::findOrFail($id);

        return view('backend.pages_backend.blog_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = BlogCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blog_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/blog_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.blog_categories.index')->with('messageupdate', 'Blog Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Blog category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = BlogCategory::findOrFail($id);
        if ($record->blogs()->exists()) {
            return back()->with('messagedelete_error', 'This category still has blogs.');
        }
        if ($record->subCategories()->exists()) {
            return back()->with('messagedelete_error', 'This category still has sub categories.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.blog_categories.index')->with('messagedelete', 'Blog Category moved to trash.');
    }
}
