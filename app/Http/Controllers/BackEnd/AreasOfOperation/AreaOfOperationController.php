<?php

namespace App\Http\Controllers\BackEnd\AreasOfOperation;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\AreaOfOperation;
use App\Models\Country;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaOfOperationController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = AreaOfOperation::class;
    protected string $viewPath = 'backend.pages_backend.areas_of_operation';
    protected string $routeBase = 'cms.areas_of_operation';
    protected string $label = 'Area of Operation';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:areas_of_operation');
        $this->middleware('permission:area-of-operation-list', ['only' => ['index']]);
        $this->middleware('permission:area-of-operation-show', ['only' => ['show']]);
        $this->middleware('permission:area-of-operation-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:area-of-operation-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:area-of-operation-delete', ['only' => ['destroy']]);
        $this->middleware('permission:area-of-operation-restore|area-of-operation-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:area-of-operation-restore', ['only' => ['restore']]);
        $this->middleware('permission:area-of-operation-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = AreaOfOperation::query()
            ->with(['country', 'district'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['name', 'description'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.areas_of_operation.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.areas_of_operation.create', [
            'record' => null,
            'countries' => Country::query()->orderBy('country_name')->get(),
            'districts' => District::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['nullable', 'integer', 'exists:central.countries,id'],
            'district_id' => ['nullable', 'integer', 'exists:central.districts,id'],
            'description' => ['nullable', 'string', 'max:10000'],
            'map_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new AreaOfOperation();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.areas_of_operation.index')->with('messagesave', 'Area of Operation created successfully.');
    }

    public function show($id)
    {
        $record = AreaOfOperation::query()->with(['country', 'district'])->findOrFail($id);

        return view('backend.pages_backend.areas_of_operation.show', compact('record'));
    }

    public function edit($id)
    {
        $record = AreaOfOperation::findOrFail($id);

        return view('backend.pages_backend.areas_of_operation.edit', [
            'record' => $record,
            'countries' => Country::query()->orderBy('country_name')->get(),
            'districts' => District::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = AreaOfOperation::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['nullable', 'integer', 'exists:central.countries,id'],
            'district_id' => ['nullable', 'integer', 'exists:central.districts,id'],
            'description' => ['nullable', 'string', 'max:10000'],
            'map_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.areas_of_operation.index')->with('messageupdate', 'Area of Operation updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Area of operation duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = AreaOfOperation::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.areas_of_operation.index')->with('messagedelete', 'Area of Operation moved to trash.');
    }
}
