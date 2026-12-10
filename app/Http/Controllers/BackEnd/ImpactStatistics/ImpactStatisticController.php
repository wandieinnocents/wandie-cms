<?php

namespace App\Http\Controllers\BackEnd\ImpactStatistics;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\ImpactStatistic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpactStatisticController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = ImpactStatistic::class;
    protected string $viewPath = 'backend.pages_backend.impact_statistics';
    protected string $routeBase = 'cms.impact_statistics';
    protected string $label = 'Impact Statistic';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:impact_statistics');
        $this->middleware('permission:impact-statistic-list', ['only' => ['index']]);
        $this->middleware('permission:impact-statistic-show', ['only' => ['show']]);
        $this->middleware('permission:impact-statistic-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:impact-statistic-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:impact-statistic-delete', ['only' => ['destroy']]);
        $this->middleware('permission:impact-statistic-restore|impact-statistic-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:impact-statistic-restore', ['only' => ['restore']]);
        $this->middleware('permission:impact-statistic-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = ImpactStatistic::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['label', 'description'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.impact_statistics.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.impact_statistics.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'suffix' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new ImpactStatistic();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.impact_statistics.index')->with('messagesave', 'Impact Statistic created successfully.');
    }

    public function show($id)
    {
        $record = ImpactStatistic::query()->findOrFail($id);

        return view('backend.pages_backend.impact_statistics.show', compact('record'));
    }

    public function edit($id)
    {
        $record = ImpactStatistic::findOrFail($id);

        return view('backend.pages_backend.impact_statistics.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = ImpactStatistic::findOrFail($id);

        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'suffix' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.impact_statistics.index')->with('messageupdate', 'Impact Statistic updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'label', [
            'is_active' => false,
        ], 'Impact statistic duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = ImpactStatistic::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.impact_statistics.index')->with('messagedelete', 'Impact Statistic moved to trash.');
    }
}
