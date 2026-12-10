<?php

namespace App\Http\Controllers\BackEnd\Goals;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Goal::class;
    protected string $viewPath = 'backend.pages_backend.goals';
    protected string $routeBase = 'cms.goals';
    protected string $label = 'Goal';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:goals');
        $this->middleware('permission:goal-list', ['only' => ['index']]);
        $this->middleware('permission:goal-show', ['only' => ['show']]);
        $this->middleware('permission:goal-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:goal-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:goal-delete', ['only' => ['destroy']]);
        $this->middleware('permission:goal-restore|goal-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:goal-restore', ['only' => ['restore']]);
        $this->middleware('permission:goal-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Goal::query()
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

        return view('backend.pages_backend.goals.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.goals.create', [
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

        $record = new Goal();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.goals.index')->with('messagesave', 'Goal created successfully.');
    }

    public function show($id)
    {
        $record = Goal::query()->findOrFail($id);

        return view('backend.pages_backend.goals.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Goal::findOrFail($id);

        return view('backend.pages_backend.goals.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Goal::findOrFail($id);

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

        return redirect()->route('cms.goals.index')->with('messageupdate', 'Goal updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Goal duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Goal::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.goals.index')->with('messagedelete', 'Goal moved to trash.');
    }
}
