<?php

namespace App\Http\Controllers\BackEnd\SliderPlacements;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\SliderPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SliderPlacementController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = SliderPlacement::class;
    protected string $viewPath = 'backend.pages_backend.slider_placements';
    protected string $routeBase = 'cms.slider_placements';
    protected string $label = 'Slider Placement';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:slider_placements');
        $this->middleware('permission:slider-placement-list', ['only' => ['index']]);
        $this->middleware('permission:slider-placement-show', ['only' => ['show']]);
        $this->middleware('permission:slider-placement-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:slider-placement-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:slider-placement-delete', ['only' => ['destroy']]);
        $this->middleware('permission:slider-placement-restore|slider-placement-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:slider-placement-restore', ['only' => ['restore']]);
        $this->middleware('permission:slider-placement-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = SliderPlacement::query()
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

        return view('backend.pages_backend.slider_placements.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.slider_placements.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:slider_placements,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new SliderPlacement();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.slider_placements.index')->with('messagesave', 'Slider Placement created successfully.');
    }

    public function show($id)
    {
        $record = SliderPlacement::findOrFail($id);

        return view('backend.pages_backend.slider_placements.show', compact('record'));
    }

    public function edit($id)
    {
        $record = SliderPlacement::findOrFail($id);

        return view('backend.pages_backend.slider_placements.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = SliderPlacement::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:slider_placements,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.slider_placements.index')->with('messageupdate', 'Slider Placement updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Slider placement duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = SliderPlacement::findOrFail($id);
        if ($record->sliders()->exists()) {
            return back()->with('messagedelete_error', 'This placement still has sliders.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.slider_placements.index')->with('messagedelete', 'Slider Placement moved to trash.');
    }
}
