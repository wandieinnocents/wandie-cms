<?php

namespace App\Http\Controllers\BackEnd\TeamMemberCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\TeamMemberCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TeamMemberCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = TeamMemberCategory::class;
    protected string $viewPath = 'backend.pages_backend.team_member_categories';
    protected string $routeBase = 'cms.team_member_categories';
    protected string $label = 'Team Member Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:team_member_categories');
        $this->middleware('permission:team-member-category-list', ['only' => ['index']]);
        $this->middleware('permission:team-member-category-show', ['only' => ['show']]);
        $this->middleware('permission:team-member-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:team-member-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:team-member-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:team-member-category-restore|team-member-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:team-member-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:team-member-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = TeamMemberCategory::query()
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

        return view('backend.pages_backend.team_member_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.team_member_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:team_member_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/team_member_categories', []);

        $record = new TeamMemberCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.team_member_categories.index')->with('messagesave', 'Team Member Category created successfully.');
    }

    public function show($id)
    {
        $record = TeamMemberCategory::findOrFail($id);

        return view('backend.pages_backend.team_member_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = TeamMemberCategory::findOrFail($id);

        return view('backend.pages_backend.team_member_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = TeamMemberCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:team_member_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/team_member_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.team_member_categories.index')->with('messageupdate', 'Team Member Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Team member category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = TeamMemberCategory::findOrFail($id);
        if ($record->teamMembers()->exists()) {
            return back()->with('messagedelete_error', 'This category still has team members.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.team_member_categories.index')->with('messagedelete', 'Team Member Category moved to trash.');
    }
}
