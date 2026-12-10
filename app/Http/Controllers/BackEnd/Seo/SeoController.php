<?php

namespace App\Http\Controllers\BackEnd\Seo;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeoController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = SeoMeta::class;
    protected string $viewPath = 'backend.pages_backend.seo';
    protected string $routeBase = 'cms.seo';
    protected string $label = 'SEO record';
    protected array $uploadFields = ['og_image'];

    public function __construct()
    {
        $this->middleware('module.active:seo');
        $this->middleware('permission:seo-list', ['only' => ['index']]);
        $this->middleware('permission:seo-show', ['only' => ['show']]);
        $this->middleware('permission:seo-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:seo-edit', ['only' => ['edit', 'update', 'updateDefaults']]);
        $this->middleware('permission:seo-delete', ['only' => ['destroy']]);
        $this->middleware('permission:seo-restore|seo-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:seo-restore', ['only' => ['restore']]);
        $this->middleware('permission:seo-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = SeoMeta::query()
            ->with('seoable')
            ->when($search !== '', fn ($query) => $query->where('meta_title', 'like', '%'.$search.'%'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $defaults = WebsiteSetting::group('seo');

        return view('backend.pages_backend.seo.index', compact('records', 'search', 'defaults'));
    }

    public function create()
    {
        $copyFrom = old('copy_from') ? SeoMeta::find(old('copy_from')) : null;

        return view('backend.pages_backend.seo.create', [
            'record' => null,
            'targets' => $this->targetOptions(),
            'copyFrom' => $copyFrom,
        ]);
    }

    /**
     * A page can only have one SEO record, so a copy cannot be saved for the same
     * page. Opens the Add form filled in from this record for another page instead.
     */
    public function duplicate($id)
    {
        $source = SeoMeta::with('seoable')->findOrFail($id);

        return redirect()->route('cms.seo.create')
            ->withInput([
                'copy_from' => $source->id,
                'meta_title' => $source->meta_title,
                'meta_description' => $source->meta_description,
                'meta_keywords' => $source->meta_keywords,
                'canonical_url' => $source->canonical_url,
                'robots' => $source->robots,
            ])
            ->with('messagesave', 'Copied from '.$source->targetLabel().'. Choose the page this copy is for, then save.');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        [$type, $targetId] = $this->resolveTarget($request->input('target'));

        if (! $type) {
            return back()->withErrors(['target' => 'Choose a valid content record.'])->withInput();
        }

        if (SeoMeta::withTrashed()->where('seoable_type', $type)->where('seoable_id', $targetId)->exists()) {
            return back()->withErrors(['target' => 'This record already has SEO details. Edit them, or restore them from trash.'])->withInput();
        }

        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/seo');

        // A duplicate keeps the social share image of the record it was copied from.
        if (! $request->hasFile('og_image') && $request->filled('copy_from')) {
            $source = SeoMeta::find($request->integer('copy_from'));
            $data['og_image'] = $source ? copy_public_upload($source->og_image, 'website/seo') : null;
        }

        $record = new SeoMeta();
        $record->fill($data);
        $record->seoable_type = $type;
        $record->seoable_id = $targetId;
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.seo.index')->with('messagesave', 'SEO details saved.');
    }

    public function show($id)
    {
        $record = SeoMeta::with('seoable')->findOrFail($id);

        return view('backend.pages_backend.seo.show', compact('record'));
    }

    public function edit($id)
    {
        $record = SeoMeta::with('seoable')->findOrFail($id);

        return view('backend.pages_backend.seo.edit', ['record' => $record, 'targets' => []]);
    }

    public function update(Request $request, $id)
    {
        $record = SeoMeta::findOrFail($id);
        $data = $this->handleUploads($request, $this->validated($request), $this->uploadFields, 'website/seo', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.seo.index')->with('messageupdate', 'SEO details updated.');
    }

    public function destroy($id)
    {
        SeoMeta::findOrFail($id)->delete();

        return redirect()->route('cms.seo.index')->with('messagedelete', 'SEO details moved to trash.');
    }

    public function updateDefaults(Request $request)
    {
        $data = $request->validate([
            'default_meta_title' => ['nullable', 'string', 'max:255'],
            'default_meta_description' => ['nullable', 'string', 'max:500'],
            'default_meta_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        WebsiteSetting::saveGroup('seo', $data);

        return redirect()->route('cms.seo.index')->with('messageupdate', 'Site-wide SEO defaults saved.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'canonical_url' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'robots' => ['nullable', 'in:index-follow,noindex-follow,index-nofollow,noindex-nofollow'],
        ]);
    }

    private function resolveTarget(?string $value): array
    {
        [$key, $id] = array_pad(explode(':', (string) $value, 2), 2, null);
        $target = SeoMeta::TARGETS[$key] ?? null;

        if (! $target || ! ctype_digit((string) $id) || ! $target[0]::whereKey($id)->exists()) {
            return [null, null];
        }

        return [$target[0], (int) $id];
    }

    private function targetOptions(): array
    {
        $options = [];

        foreach (SeoMeta::TARGETS as $key => [$class, $column, $label]) {
            $options[$label] = $class::orderBy($column)->get(['id', $column])
                ->mapWithKeys(fn ($row) => [$key.':'.$row->id => $row->{$column}])
                ->all();
        }

        return $options;
    }
}
