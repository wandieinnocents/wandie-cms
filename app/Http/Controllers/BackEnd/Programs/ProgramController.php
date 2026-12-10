<?php

namespace App\Http\Controllers\BackEnd\Programs;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\ProgramRequest;
use App\Models\Program;
use App\Models\ProgramCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProgramController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Program::class;

    protected string $viewPath = 'backend.pages_backend.programs';

    protected string $routeBase = 'cms.programs';

    protected string $label = 'Program';

    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:programs');
        $this->middleware('permission:program-list', ['only' => ['index']]);
        $this->middleware('permission:program-show', ['only' => ['show']]);
        $this->middleware('permission:program-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:program-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:program-delete', ['only' => ['destroy']]);
        $this->middleware('permission:program-restore|program-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:program-restore', ['only' => ['restore']]);
        $this->middleware('permission:program-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Program::query()
            ->with('category')
            ->withCount(['areasOfFocus', 'expectedOutcomes'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'subtitle', 'summary'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.programs.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.programs.create', [
            'record' => null,
            'programCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(ProgramRequest $request)
    {
        $id = null;

        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        unset($data['areas_of_focus'], $data['expected_outcomes']);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/programs', []);

        $record = null;
        DB::transaction(function () use (&$record, $data, $request) {
            $record = new Program;
            $record->fill($data);
            $record->created_by = Auth::id();
            $record->updated_by = Auth::id();
            $record->save();
            $record->syncListItems('areasOfFocus', $request->input('areas_of_focus', []));
            $record->syncListItems('expectedOutcomes', $request->input('expected_outcomes', []));
        });

        return redirect()->route('cms.programs.index')->with('messagesave', 'Program created successfully.');
    }

    public function show($id)
    {
        $record = Program::query()->with(['category', 'areasOfFocus', 'expectedOutcomes'])->findOrFail($id);

        return view('backend.pages_backend.programs.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Program::with(['areasOfFocus', 'expectedOutcomes'])->findOrFail($id);

        return view('backend.pages_backend.programs.edit', [
            'record' => $record,
            'programCategories' => $this->categoryOptions($record->program_category_id),
        ]);
    }

    public function update(ProgramRequest $request, $id)
    {
        $record = Program::findOrFail($id);

        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        unset($data['areas_of_focus'], $data['expected_outcomes']);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/programs', $record->getAttributes());

        DB::transaction(function () use (&$record, $data, $request) {
            $record->fill($data);
            $record->updated_by = Auth::id();
            $record->save();
            $record->syncListItems('areasOfFocus', $request->input('areas_of_focus', []));
            $record->syncListItems('expectedOutcomes', $request->input('expected_outcomes', []));
        });

        return redirect()->route('cms.programs.index')->with('messageupdate', 'Program updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', ['is_active' => false], 'Program duplicated. It stays inactive until you turn it on.', function ($source, $copy) {
            $copy->syncListItems('areasOfFocus', $source->areasOfFocus->pluck('title')->all());
            $copy->syncListItems('expectedOutcomes', $source->expectedOutcomes->pluck('title')->all());
        });
    }

    public function destroy($id)
    {
        $record = Program::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.programs.index')->with('messagedelete', 'Program moved to trash.');
    }

    /** Active categories, plus the record's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return ProgramCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
