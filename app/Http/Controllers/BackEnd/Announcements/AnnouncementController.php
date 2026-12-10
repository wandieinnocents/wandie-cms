<?php

namespace App\Http\Controllers\BackEnd\Announcements;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Announcement::class;
    protected string $viewPath = 'backend.pages_backend.announcements';
    protected string $routeBase = 'cms.announcements';
    protected string $label = 'Announcement';
    protected array $uploadFields = ['attachment'];

    public function __construct()
    {
        $this->middleware('module.active:announcements');
        $this->middleware('permission:announcement-list', ['only' => ['index']]);
        $this->middleware('permission:announcement-show', ['only' => ['show']]);
        $this->middleware('permission:announcement-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:announcement-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:announcement-delete', ['only' => ['destroy']]);
        $this->middleware('permission:announcement-restore|announcement-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:announcement-restore', ['only' => ['restore']]);
        $this->middleware('permission:announcement-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Announcement::query()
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

        return view('backend.pages_backend.announcements.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.announcements.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,jpg,jpeg,png,webp', 'max:20480'],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_pinned' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/announcements', []);

        $record = new Announcement();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.announcements.index')->with('messagesave', 'Announcement created successfully.');
    }

    public function show($id)
    {
        $record = Announcement::query()->findOrFail($id);

        return view('backend.pages_backend.announcements.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Announcement::findOrFail($id);

        return view('backend.pages_backend.announcements.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Announcement::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,jpg,jpeg,png,webp', 'max:20480'],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_pinned' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/announcements', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.announcements.index')->with('messageupdate', 'Announcement updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', ['is_active' => false, 'is_pinned' => false], 'Announcement duplicated. It stays inactive until you turn it on. Remember to update its dates.');
    }

    public function destroy($id)
    {
        $record = Announcement::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.announcements.index')->with('messagedelete', 'Announcement moved to trash.');
    }
}
