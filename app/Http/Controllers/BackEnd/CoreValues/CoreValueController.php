<?php

namespace App\Http\Controllers\BackEnd\CoreValues;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoreValueController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = CoreValue::class;
    protected string $viewPath = 'backend.pages_backend.core_values';
    protected string $routeBase = 'cms.core_values';
    protected string $label = 'Core Value';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:core_values');
        $this->middleware('permission:core-value-list', ['only' => ['index']]);
        $this->middleware('permission:core-value-show', ['only' => ['show']]);
        $this->middleware('permission:core-value-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:core-value-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:core-value-delete', ['only' => ['destroy']]);
        $this->middleware('permission:core-value-restore|core-value-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:core-value-restore', ['only' => ['restore']]);
        $this->middleware('permission:core-value-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = CoreValue::query()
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

        return view('backend.pages_backend.core_values.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.core_values.create', [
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

        $record = new CoreValue();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.core_values.index')->with('messagesave', 'Core Value created successfully.');
    }

    public function show($id)
    {
        $record = CoreValue::query()->findOrFail($id);

        return view('backend.pages_backend.core_values.show', compact('record'));
    }

    public function edit($id)
    {
        $record = CoreValue::findOrFail($id);

        return view('backend.pages_backend.core_values.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = CoreValue::findOrFail($id);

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

        return redirect()->route('cms.core_values.index')->with('messageupdate', 'Core Value updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Core value duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = CoreValue::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.core_values.index')->with('messagedelete', 'Core Value moved to trash.');
    }
}
