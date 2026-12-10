<?php

namespace App\Http\Controllers\BackEnd\Objectives;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Objective;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObjectiveController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Objective::class;
    protected string $viewPath = 'backend.pages_backend.objectives';
    protected string $routeBase = 'cms.objectives';
    protected string $label = 'Objective';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:objectives');
        $this->middleware('permission:objective-list', ['only' => ['index']]);
        $this->middleware('permission:objective-show', ['only' => ['show']]);
        $this->middleware('permission:objective-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:objective-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:objective-delete', ['only' => ['destroy']]);
        $this->middleware('permission:objective-restore|objective-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:objective-restore', ['only' => ['restore']]);
        $this->middleware('permission:objective-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Objective::query()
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

        return view('backend.pages_backend.objectives.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.objectives.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new Objective();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.objectives.index')->with('messagesave', 'Objective created successfully.');
    }

    public function show($id)
    {
        $record = Objective::query()->findOrFail($id);

        return view('backend.pages_backend.objectives.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Objective::findOrFail($id);

        return view('backend.pages_backend.objectives.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Objective::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.objectives.index')->with('messageupdate', 'Objective updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Objective duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Objective::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.objectives.index')->with('messagedelete', 'Objective moved to trash.');
    }
}
