<?php

namespace App\Http\Controllers\BackEnd\Banners;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BannerPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BannerController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Banner::class;
    protected string $viewPath = 'backend.pages_backend.banners';
    protected string $routeBase = 'cms.banners';
    protected string $label = 'Banner';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:banners');
        $this->middleware('permission:banner-list', ['only' => ['index']]);
        $this->middleware('permission:banner-show', ['only' => ['show']]);
        $this->middleware('permission:banner-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:banner-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:banner-delete', ['only' => ['destroy']]);
        $this->middleware('permission:banner-restore|banner-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:banner-restore', ['only' => ['restore']]);
        $this->middleware('permission:banner-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Banner::query()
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

        return view('backend.pages_backend.banners.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.banners.create', [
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
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'banner_placement_id' => ['required', 'integer', 'exists:banner_placements,id,deleted_at,NULL'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/banners', []);

        $record = new Banner();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.banners.index')->with('messagesave', 'Banner created successfully.');
    }

    public function show($id)
    {
        $record = Banner::query()->with('placement')->findOrFail($id);

        return view('backend.pages_backend.banners.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Banner::findOrFail($id);

        return view('backend.pages_backend.banners.edit', [
            'record' => $record,
            'placements' => $this->placementOptions($record->banner_placement_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Banner::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'banner_placement_id' => ['required', 'integer', 'exists:banner_placements,id,deleted_at,NULL'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/banners', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.banners.index')->with('messageupdate', 'Banner updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', [
            'is_active' => false,
        ], 'Banner duplicated. It stays inactive until you turn it on. Remember to check its dates.');
    }

    public function destroy($id)
    {
        $record = Banner::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.banners.index')->with('messagedelete', 'Banner moved to trash.');
    }

    /** Active placements, plus the record's current one even if it was turned off. */
    private function placementOptions(?int $currentId = null)
    {
        return BannerPlacement::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
