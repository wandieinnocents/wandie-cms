<?php

namespace App\Http\Controllers\BackEnd\Milestones;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MilestoneController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Milestone::class;
    protected string $viewPath = 'backend.pages_backend.milestones';
    protected string $routeBase = 'cms.milestones';
    protected string $label = 'Milestone';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:milestones');
        $this->middleware('permission:milestone-list', ['only' => ['index']]);
        $this->middleware('permission:milestone-show', ['only' => ['show']]);
        $this->middleware('permission:milestone-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:milestone-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:milestone-delete', ['only' => ['destroy']]);
        $this->middleware('permission:milestone-restore|milestone-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:milestone-restore', ['only' => ['restore']]);
        $this->middleware('permission:milestone-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Milestone::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'description'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.milestones.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.milestones.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1000', 'max:9999'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/milestones', []);

        $record = new Milestone();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.milestones.index')->with('messagesave', 'Milestone created successfully.');
    }

    public function show($id)
    {
        $record = Milestone::query()->findOrFail($id);

        return view('backend.pages_backend.milestones.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Milestone::findOrFail($id);

        return view('backend.pages_backend.milestones.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Milestone::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1000', 'max:9999'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/milestones', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.milestones.index')->with('messageupdate', 'Milestone updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Milestone duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Milestone::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.milestones.index')->with('messagedelete', 'Milestone moved to trash.');
    }
}
