<?php

namespace App\Http\Controllers\BackEnd\Departments;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DepartmentController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Department::class;
    protected string $viewPath = 'backend.pages_backend.departments';
    protected string $routeBase = 'cms.departments';
    protected string $label = 'Department';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:departments');
        $this->middleware('permission:department-list', ['only' => ['index']]);
        $this->middleware('permission:department-show', ['only' => ['show']]);
        $this->middleware('permission:department-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:department-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:department-delete', ['only' => ['destroy']]);
        $this->middleware('permission:department-restore|department-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:department-restore', ['only' => ['restore']]);
        $this->middleware('permission:department-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Department::query()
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

        return view('backend.pages_backend.departments.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.departments.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:departments,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new Department();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.departments.index')->with('messagesave', 'Department created successfully.');
    }

    public function show($id)
    {
        $record = Department::query()->findOrFail($id);

        return view('backend.pages_backend.departments.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Department::findOrFail($id);

        return view('backend.pages_backend.departments.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Department::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:departments,slug,'.$id],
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

        return redirect()->route('cms.departments.index')->with('messageupdate', 'Department updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', ['is_active' => false], 'Department duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Department::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.departments.index')->with('messagedelete', 'Department moved to trash.');
    }
}
