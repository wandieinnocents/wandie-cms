<?php

namespace App\Http\Controllers\BackEnd\Events;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Event::class;
    protected string $viewPath = 'backend.pages_backend.events';
    protected string $routeBase = 'cms.events';
    protected string $label = 'Event';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:events');
        $this->middleware('permission:event-list', ['only' => ['index']]);
        $this->middleware('permission:event-show', ['only' => ['show']]);
        $this->middleware('permission:event-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:event-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:event-delete', ['only' => ['destroy']]);
        $this->middleware('permission:event-restore|event-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:event-restore', ['only' => ['restore']]);
        $this->middleware('permission:event-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Event::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'venue', 'summary'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.events.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.events.create', [
            'record' => null,
            'eventCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:events,slug'],
            'event_category_id' => ['required', 'integer', 'exists:event_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'venue' => ['nullable', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/events', []);

        $record = new Event();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.events.index')->with('messagesave', 'Event created successfully.');
    }

    public function show($id)
    {
        $record = Event::query()->with('category')->findOrFail($id);

        return view('backend.pages_backend.events.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Event::findOrFail($id);

        return view('backend.pages_backend.events.edit', [
            'record' => $record,
            'eventCategories' => $this->categoryOptions($record->event_category_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Event::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:events,slug,'.$id],
            'event_category_id' => ['required', 'integer', 'exists:event_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'venue' => ['nullable', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/events', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.events.index')->with('messageupdate', 'Event updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', ['is_active' => false], 'Event duplicated. It stays inactive until you turn it on. Remember to update its dates.');
    }

    public function destroy($id)
    {
        $record = Event::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.events.index')->with('messagedelete', 'Event moved to trash.');
    }

    /** Active categories, plus the record's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return EventCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
