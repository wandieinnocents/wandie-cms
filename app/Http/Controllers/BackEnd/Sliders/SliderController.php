<?php

namespace App\Http\Controllers\BackEnd\Sliders;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\SliderPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SliderController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Slider::class;
    protected string $viewPath = 'backend.pages_backend.sliders';
    protected string $routeBase = 'cms.sliders';
    protected string $label = 'Slider';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:sliders');
        $this->middleware('permission:slider-list', ['only' => ['index']]);
        $this->middleware('permission:slider-show', ['only' => ['show']]);
        $this->middleware('permission:slider-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:slider-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:slider-delete', ['only' => ['destroy']]);
        $this->middleware('permission:slider-restore|slider-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:slider-restore', ['only' => ['restore']]);
        $this->middleware('permission:slider-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Slider::query()
            ->with('placement')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.sliders.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.sliders.create', [
            'record' => null,
            'placements' => $this->placementOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'slider_placement_id' => ['required', 'integer', 'exists:slider_placements,id,deleted_at,NULL'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/sliders', []);

        $record = new Slider();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.sliders.index')->with('messagesave', 'Slider created successfully.');
    }

    public function show($id)
    {
        $record = Slider::query()->with('placement')->findOrFail($id);

        return view('backend.pages_backend.sliders.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Slider::findOrFail($id);

        return view('backend.pages_backend.sliders.edit', [
            'record' => $record,
            'placements' => $this->placementOptions($record->slider_placement_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Slider::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'slider_placement_id' => ['required', 'integer', 'exists:slider_placements,id,deleted_at,NULL'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/sliders', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.sliders.index')->with('messageupdate', 'Slider updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Slider duplicated. It stays inactive until you turn it on. Remember to check its dates.');
    }

    public function destroy($id)
    {
        $record = Slider::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.sliders.index')->with('messagedelete', 'Slider moved to trash.');
    }

    /** Active placements, plus the record's current one even if it was turned off. */
    private function placementOptions(?int $currentId = null)
    {
        return SliderPlacement::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
