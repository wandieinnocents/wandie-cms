<?php

namespace App\Http\Controllers\BackEnd\Blogs;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Blog::class;
    protected string $viewPath = 'backend.pages_backend.blogs';
    protected string $routeBase = 'cms.blogs';
    protected string $label = 'Blog';
    protected array $uploadFields = ['featured_image'];

    public function __construct()
    {
        $this->middleware('module.active:blogs');
        $this->middleware('permission:blog-list', ['only' => ['index']]);
        $this->middleware('permission:blog-show', ['only' => ['show']]);
        $this->middleware('permission:blog-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:blog-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:blog-delete', ['only' => ['destroy']]);
        $this->middleware('permission:blog-restore|blog-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:blog-restore', ['only' => ['restore']]);
        $this->middleware('permission:blog-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Blog::query()
            ->with(['author', 'category', 'subCategory'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'slug', 'excerpt'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.blogs.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.blogs.create', [
            'record' => null,
            'authors' => User::query()->orderBy('first_name')->get(),
            'blogCategories' => BlogCategory::query()->orderBy('name')->get(),
            'blogSubCategories' => $this->subCategoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blogs,slug'],
            'author_id' => ['required', 'integer', 'exists:users,id'],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'blog_sub_category_id' => $this->subCategoryRules($request),
            'excerpt' => ['nullable', 'string', 'max:10000'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/blogs', []);

        $record = new Blog();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.blogs.index')->with('messagesave', 'Blog created successfully.');
    }

    public function show($id)
    {
        $record = Blog::query()->with(['author', 'category', 'subCategory'])->findOrFail($id);

        return view('backend.pages_backend.blogs.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Blog::findOrFail($id);

        return view('backend.pages_backend.blogs.edit', [
            'record' => $record,
            'authors' => User::query()->orderBy('first_name')->get(),
            'blogCategories' => BlogCategory::query()->orderBy('name')->get(),
            'blogSubCategories' => $this->subCategoryOptions($record->blog_sub_category_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Blog::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blogs,slug,'.$id],
            'author_id' => ['required', 'integer', 'exists:users,id'],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'blog_sub_category_id' => $this->subCategoryRules($request),
            'excerpt' => ['nullable', 'string', 'max:10000'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/blogs', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.blogs.index')->with('messageupdate', 'Blog updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'status' => 'draft',
            'published_at' => null,
            'is_featured' => false,
        ], 'Blog duplicated as a draft.');
    }

    public function destroy($id)
    {
        $record = Blog::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.blogs.index')->with('messagedelete', 'Blog moved to trash.');
    }

    /** Active sub categories, plus the blog's current one even if it was turned off. */
    private function subCategoryOptions(?int $currentId = null)
    {
        return BlogSubCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /** A sub category must belong to the chosen category, and is required when that category has active ones. */
    private function subCategoryRules(Request $request): array
    {
        $categoryId = (int) $request->input('blog_category_id');

        return [
            Rule::requiredIf(fn () => $categoryId > 0 && BlogSubCategory::query()
                ->where('blog_category_id', $categoryId)->where('is_active', true)->exists()),
            'nullable',
            'integer',
            Rule::exists('blog_sub_categories', 'id')->where('blog_category_id', $categoryId)->whereNull('deleted_at'),
        ];
    }
}
