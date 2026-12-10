<?php

namespace App\Http\Controllers\BackEnd\EventCategories;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventCategoryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = EventCategory::class;
    protected string $viewPath = 'backend.pages_backend.event_categories';
    protected string $routeBase = 'cms.event_categories';
    protected string $label = 'Event Category';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:event_categories');
        $this->middleware('permission:event-category-list', ['only' => ['index']]);
        $this->middleware('permission:event-category-show', ['only' => ['show']]);
        $this->middleware('permission:event-category-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:event-category-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:event-category-delete', ['only' => ['destroy']]);
        $this->middleware('permission:event-category-restore|event-category-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:event-category-restore', ['only' => ['restore']]);
        $this->middleware('permission:event-category-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = EventCategory::query()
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

        return view('backend.pages_backend.event_categories.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.event_categories.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:event_categories,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/event_categories', []);

        $record = new EventCategory();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.event_categories.index')->with('messagesave', 'Event Category created successfully.');
    }

    public function show($id)
    {
        $record = EventCategory::findOrFail($id);

        return view('backend.pages_backend.event_categories.show', compact('record'));
    }

    public function edit($id)
    {
        $record = EventCategory::findOrFail($id);

        return view('backend.pages_backend.event_categories.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = EventCategory::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:event_categories,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/event_categories', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.event_categories.index')->with('messageupdate', 'Event Category updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Event category duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = EventCategory::findOrFail($id);
        if ($record->events()->exists()) {
            return back()->with('messagedelete_error', 'This category still has events.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.event_categories.index')->with('messagedelete', 'Event Category moved to trash.');
    }
}
