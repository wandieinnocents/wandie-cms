<?php

namespace App\Http\Controllers\BackEnd\TeamMembers;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\StaffPosition;
use App\Models\TeamMember;
use App\Models\TeamMemberCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamMemberController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = TeamMember::class;
    protected string $viewPath = 'backend.pages_backend.team_members';
    protected string $routeBase = 'cms.team_members';
    protected string $label = 'Team Member';
    protected array $uploadFields = ['photo'];

    public function __construct()
    {
        $this->middleware('module.active:team_members');
        $this->middleware('permission:team-member-list', ['only' => ['index']]);
        $this->middleware('permission:team-member-show', ['only' => ['show']]);
        $this->middleware('permission:team-member-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:team-member-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:team-member-delete', ['only' => ['destroy']]);
        $this->middleware('permission:team-member-restore|team-member-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:team-member-restore', ['only' => ['restore']]);
        $this->middleware('permission:team-member-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = TeamMember::query()
            ->with(['department', 'category'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['name', 'position', 'email'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.team_members.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.team_members.create', [
            'record' => null,
            'teamMemberCategories' => $this->categoryOptions(),
            'departmentOptions' => Department::query()->orderBy('name')->get(),
            'staffPositions' => StaffPosition::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'team_member_category_id' => ['required', 'integer', 'exists:team_member_categories,id,deleted_at,NULL'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'staff_position_id' => ['nullable', 'integer', 'exists:staff_positions,id'],
            'bio' => ['nullable', 'string', 'max:10000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'is_leadership' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['social_links'] = array_filter($data['social_links'] ?? []);
        $data['is_leadership'] = $request->boolean('is_leadership');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/team_members', []);

        $record = new TeamMember();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.team_members.index')->with('messagesave', 'Team Member created successfully.');
    }

    public function show($id)
    {
        $record = TeamMember::query()->with(['department', 'staffPosition', 'category'])->findOrFail($id);

        return view('backend.pages_backend.team_members.show', compact('record'));
    }

    public function edit($id)
    {
        $record = TeamMember::findOrFail($id);

        return view('backend.pages_backend.team_members.edit', [
            'record' => $record,
            'teamMemberCategories' => $this->categoryOptions($record->team_member_category_id),
            'departmentOptions' => Department::query()->orderBy('name')->get(),
            'staffPositions' => StaffPosition::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = TeamMember::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'team_member_category_id' => ['required', 'integer', 'exists:team_member_categories,id,deleted_at,NULL'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'staff_position_id' => ['nullable', 'integer', 'exists:staff_positions,id'],
            'bio' => ['nullable', 'string', 'max:10000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'is_leadership' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['social_links'] = array_filter($data['social_links'] ?? []);
        $data['is_leadership'] = $request->boolean('is_leadership');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/team_members', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.team_members.index')->with('messageupdate', 'Team Member updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', ['is_active' => false], 'Team member duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = TeamMember::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.team_members.index')->with('messagedelete', 'Team Member moved to trash.');
    }

    /** Active categories, plus the record's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return TeamMemberCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
