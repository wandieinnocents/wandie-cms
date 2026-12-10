<?php

namespace App\Http\Controllers\BackEnd\BannerPlacements;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\BannerPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BannerPlacementController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = BannerPlacement::class;
    protected string $viewPath = 'backend.pages_backend.banner_placements';
    protected string $routeBase = 'cms.banner_placements';
    protected string $label = 'Banner Placement';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:banner_placements');
        $this->middleware('permission:banner-placement-list', ['only' => ['index']]);
        $this->middleware('permission:banner-placement-show', ['only' => ['show']]);
        $this->middleware('permission:banner-placement-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:banner-placement-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:banner-placement-delete', ['only' => ['destroy']]);
        $this->middleware('permission:banner-placement-restore|banner-placement-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:banner-placement-restore', ['only' => ['restore']]);
        $this->middleware('permission:banner-placement-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = BannerPlacement::query()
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

        return view('backend.pages_backend.banner_placements.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.banner_placements.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:banner_placements,slug'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new BannerPlacement();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.banner_placements.index')->with('messagesave', 'Banner Placement created successfully.');
    }

    public function show($id)
    {
        $record = BannerPlacement::findOrFail($id);

        return view('backend.pages_backend.banner_placements.show', compact('record'));
    }

    public function edit($id)
    {
        $record = BannerPlacement::findOrFail($id);

        return view('backend.pages_backend.banner_placements.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = BannerPlacement::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:banner_placements,slug,'.$id],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.banner_placements.index')->with('messageupdate', 'Banner Placement updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'name', [
            'is_active' => false,
        ], 'Banner placement duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = BannerPlacement::findOrFail($id);
        if ($record->banners()->exists()) {
            return back()->with('messagedelete_error', 'This placement still has banners.');
        }

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.banner_placements.index')->with('messagedelete', 'Banner Placement moved to trash.');
    }
}
