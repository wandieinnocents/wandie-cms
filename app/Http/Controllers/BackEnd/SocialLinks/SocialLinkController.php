<?php

namespace App\Http\Controllers\BackEnd\SocialLinks;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialLinkController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = SocialLink::class;
    protected string $viewPath = 'backend.pages_backend.social_links';
    protected string $routeBase = 'cms.social_links';
    protected string $label = 'Social Media Link';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:social_links');
        $this->middleware('permission:social-link-list', ['only' => ['index']]);
        $this->middleware('permission:social-link-show', ['only' => ['show']]);
        $this->middleware('permission:social-link-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:social-link-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:social-link-delete', ['only' => ['destroy']]);
        $this->middleware('permission:social-link-restore|social-link-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:social-link-restore', ['only' => ['restore']]);
        $this->middleware('permission:social-link-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = SocialLink::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['platform', 'url'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.social_links.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.social_links.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'platform' => ['required', 'string', 'max:255'],
            // "#" is a placeholder for a link that is not known yet.
            'url' => array_merge(['required', 'max:2048'], $request->input('url') === '#' ? [] : [new \App\Rules\WebAddress]),
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record = new SocialLink();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.social_links.index')->with('messagesave', 'Social Media Link created successfully.');
    }

    public function show($id)
    {
        $record = SocialLink::query()->findOrFail($id);

        return view('backend.pages_backend.social_links.show', compact('record'));
    }

    public function edit($id)
    {
        $record = SocialLink::findOrFail($id);

        return view('backend.pages_backend.social_links.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = SocialLink::findOrFail($id);

        $data = $request->validate([
            'platform' => ['required', 'string', 'max:255'],
            // "#" is a placeholder for a link that is not known yet.
            'url' => array_merge(['required', 'max:2048'], $request->input('url') === '#' ? [] : [new \App\Rules\WebAddress]),
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.social_links.index')->with('messageupdate', 'Social Media Link updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'platform', [
            'is_active' => false,
        ], 'Social link duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = SocialLink::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.social_links.index')->with('messagedelete', 'Social Media Link moved to trash.');
    }
}
