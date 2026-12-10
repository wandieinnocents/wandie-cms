<?php

namespace App\Http\Controllers\BackEnd\HowWeWork;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\HowWeWorkStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** About Us > How We Work: the steps shown in the About page's "How We Work" section. */
class HowWeWorkController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = HowWeWorkStep::class;
    protected string $viewPath = 'backend.pages_backend.how_we_work';
    protected string $routeBase = 'cms.how_we_work';
    protected string $label = 'How We Work step';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:how_we_work');
        $this->middleware('permission:how-we-work-list', ['only' => ['index']]);
        $this->middleware('permission:how-we-work-show', ['only' => ['show']]);
        $this->middleware('permission:how-we-work-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:how-we-work-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:how-we-work-delete', ['only' => ['destroy']]);
        $this->middleware('permission:how-we-work-restore|how-we-work-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:how-we-work-restore', ['only' => ['restore']]);
        $this->middleware('permission:how-we-work-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = HowWeWorkStep::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($inner) => $inner
                ->where('title', 'like', '%'.$search.'%')
                ->orWhere('subtitle', 'like', '%'.$search.'%')))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view($this->viewPath.'.index', compact('records', 'search'));
    }

    public function create()
    {
        return view($this->viewPath.'.create', ['record' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/how_we_work', []);

        $record = new HowWeWorkStep();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.how_we_work.index')->with('messagesave', 'Step created successfully.');
    }

    public function show($id)
    {
        return view($this->viewPath.'.show', ['record' => HowWeWorkStep::findOrFail($id)]);
    }

    public function edit($id)
    {
        return view($this->viewPath.'.edit', ['record' => HowWeWorkStep::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $record = HowWeWorkStep::findOrFail($id);
        $data = $this->validated($request);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/how_we_work', $record->getAttributes());

        if ($request->boolean('remove_image') && ! $request->hasFile('image') && $record->image) {
            delete_public_upload($record->image);
            $data['image'] = null;
        }

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.how_we_work.index')->with('messageupdate', 'Step updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', ['is_active' => false], 'Step duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = HowWeWorkStep::findOrFail($id);
        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.how_we_work.index')->with('messagedelete', 'Step moved to trash.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], ['sort_order' => 'display order']);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
