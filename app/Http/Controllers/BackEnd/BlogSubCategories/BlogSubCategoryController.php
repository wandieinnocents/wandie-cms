<?php

namespace App\Http\Controllers\BackEnd\BlogSubCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogSubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogSubCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = BlogSubCategory::class;
    protected string $viewPath = 'backend.pages_backend.blog_sub_categories';
    protected string $routeBase = 'cms.blog_sub_categories';
    protected string $label = 'Blog Sub Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:blog_sub_categories');
        $this->middleware('permission:blog-sub-category-list', ['only' => ['index']]);
        $this->middleware('permission:blog-sub-category-show', ['only' => ['show']]);
        $this->middleware('permission:blog-sub-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:blog-sub-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:blog-sub-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:blog-sub-category-restore|blog-sub-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:blog-sub-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:blog-sub-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = BlogSubCategory::query()
            ->with('category')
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

        return view('backend.pages_backend.blog_sub_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.blog_sub_categories.create', [
            'record' => null,
            'blogCategories' => BlogCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blog_sub_categories,slug'],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id,deleted_at,NULL'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/blog_sub_categories', []);

        $record = new BlogSubCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.blog_sub_categories.index')->with('messagesave', 'Blog Sub Category created successfully.');
    }

    public function show($id)
    {
        $record = BlogSubCategory::with('category')->findOrFail($id);

        return view('backend.pages_backend.blog_sub_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = BlogSubCategory::findOrFail($id);

        return view('backend.pages_backend.blog_sub_categories.edit', [
            'record' => $record,
            'blogCategories' => BlogCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = BlogSubCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blog_sub_categories,slug,'.$id],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id,deleted_at,NULL'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/blog_sub_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.blog_sub_categories.index')->with('messageupdate', 'Blog Sub Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Blog sub category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = BlogSubCategory::findOrFail($id);
        if ($record->blogs()->exists()) {
            return back()->with('messagedelete_error', 'This category still has blogs.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.blog_sub_categories.index')->with('messagedelete', 'Blog Sub Category moved to trash.');
    }
}
