<?php

namespace App\Http\Controllers\BackEnd\CallToActions;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\CallToAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Call to action bands for the website pages. The sidebar opens this list from each
 * page's menu with ?for=<page>; that filter is kept through create, edit and save.
 */
class CallToActionController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = CallToAction::class;
    protected string $viewPath = 'backend.pages_backend.call_to_actions';
    protected string $routeBase = 'cms.call_to_actions';
    protected string $label = 'Call To Action';
    protected array $uploadFields = ['background_image'];

    public function __construct()
    {
        $this->middleware('module.active:call_to_actions');
        $this->middleware('permission:call-to-action-list', ['only' => ['index']]);
        $this->middleware('permission:call-to-action-show', ['only' => ['show']]);
        $this->middleware('permission:call-to-action-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:call-to-action-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:call-to-action-delete', ['only' => ['destroy']]);
        $this->middleware('permission:call-to-action-restore|call-to-action-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:call-to-action-restore', ['only' => ['restore']]);
        $this->middleware('permission:call-to-action-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $for = $this->pageFilter($request);

        $records = CallToAction::query()
            ->when($for, fn ($query) => $query->where('page', $for))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'subtitle', 'description'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderBy('page')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view($this->viewPath.'.index', compact('records', 'search', 'for'));
    }

    public function create(Request $request)
    {
        return view($this->viewPath.'.create', ['record' => null, 'for' => $this->pageFilter($request)]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/call_to_actions', []);

        $record = new CallToAction();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.call_to_actions.index', $this->forParam($request))->with('messagesave', 'Call To Action created successfully.');
    }

    public function show(Request $request, $id)
    {
        $record = CallToAction::findOrFail($id);

        return view($this->viewPath.'.show', ['record' => $record, 'for' => $this->pageFilter($request)]);
    }

    public function edit(Request $request, $id)
    {
        $record = CallToAction::findOrFail($id);

        return view($this->viewPath.'.edit', ['record' => $record, 'for' => $this->pageFilter($request)]);
    }

    public function update(Request $request, $id)
    {
        $record = CallToAction::findOrFail($id);
        $data = $this->validated($request);
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/call_to_actions', $record->getAttributes());

        if ($request->boolean('remove_background_image') && ! $request->hasFile('background_image') && $record->background_image) {
            delete_public_upload($record->background_image);
            $data['background_image'] = null;
        }

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.call_to_actions.index', $this->forParam($request))->with('messageupdate', 'Call To Action updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', ['is_active' => false], 'Call To Action duplicated. It stays inactive until you turn it on.');
    }

    public function destroy(Request $request, $id)
    {
        $record = CallToAction::findOrFail($id);
        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.call_to_actions.index', $this->forParam($request))->with('messagedelete', 'Call To Action moved to trash.');
    }

    private function validated(Request $request): array
    {
        // Site paths (/quote), full links, www. links, #anchors, tel: and mailto: are all allowed.
        $link = ['nullable', 'string', 'max:2048', 'regex:/^(\/|#|https?:\/\/|www\.|tel:|mailto:)/i'];

        $data = $request->validate([
            'page' => ['required', Rule::in(array_keys(CallToAction::activePages()))],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'button1_text' => ['nullable', 'required_with:button1_url', 'string', 'max:60'],
            'button1_url' => array_merge($link, ['required_with:button1_text']),
            'button1_icon' => ['nullable', 'string', 'max:255'],
            'button2_text' => ['nullable', 'required_with:button2_url', 'string', 'max:60'],
            'button2_url' => array_merge($link, ['required_with:button2_text']),
            'button2_icon' => ['nullable', 'string', 'max:255'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'button1_url.regex' => 'Start the link with /, https://, www., #, tel: or mailto:',
            'button2_url.regex' => 'Start the link with /, https://, www., #, tel: or mailto:',
        ], [
            'button1_text' => 'button 1 text', 'button1_url' => 'button 1 link', 'button1_icon' => 'button 1 icon',
            'button2_text' => 'button 2 text', 'button2_url' => 'button 2 link', 'button2_icon' => 'button 2 icon',
            'sort_order' => 'display order',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        unset($data['remove_background_image']);

        return $data;
    }

    /** The page the list is filtered to (?for=about), if it is a known page. */
    private function pageFilter(Request $request): ?string
    {
        $for = (string) $request->query('for', $request->input('for', ''));

        return array_key_exists($for, CallToAction::activePages()) ? $for : null;
    }

    private function forParam(Request $request): array
    {
        $for = $this->pageFilter($request);

        return $for ? ['for' => $for] : [];
    }
}
