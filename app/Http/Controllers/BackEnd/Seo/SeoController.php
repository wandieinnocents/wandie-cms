<?php

namespace App\Http\Controllers\BackEnd\Seo;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use App\Models\WebsiteSetting;
use App\Services\Admin\Configuration\SeoRecordService;
use App\Services\Admin\Configuration\SettingsService;
use Illuminate\Http\Request;

/**
 * Saving goes through SeoRecordService and the defaults through the "seo" group of
 * SettingsService, both shared with the API (/api/v1/admin/seo, /admin/settings/seo).
 */
class SeoController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = SeoMeta::class;

    protected string $viewPath = 'backend.pages_backend.seo';

    protected string $routeBase = 'cms.seo';

    protected string $label = 'SEO record';

    protected array $uploadFields = ['og_image'];

    public function __construct(private SeoRecordService $seo)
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
        $this->seo->store($request, $request->user());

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
        $this->seo->change(SeoMeta::findOrFail($id), $request, $request->user());

        return redirect()->route('cms.seo.index')->with('messageupdate', 'SEO details updated.');
    }

    public function destroy($id)
    {
        SeoMeta::findOrFail($id)->delete();

        return redirect()->route('cms.seo.index')->with('messagedelete', 'SEO details moved to trash.');
    }

    public function updateDefaults(Request $request, SettingsService $settings)
    {
        $settings->save('seo', $request);

        return redirect()->route('cms.seo.index')->with('messageupdate', 'Site-wide SEO defaults saved.');
    }

    private function targetOptions(): array
    {
        return $this->seo->targetOptions();
    }
}
