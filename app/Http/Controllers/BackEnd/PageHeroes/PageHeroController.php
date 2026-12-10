<?php

namespace App\Http\Controllers\BackEnd\PageHeroes;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\PageHero;
use App\Services\Website\Pages\PageHeroService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Hero Section: one banner (title, subtitle, image) per website page. Each page's
 * sidebar menu opens its own hero with ?for=<page>; without it, every page is listed.
 */
class PageHeroController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = PageHero::class;

    protected string $viewPath = 'backend.pages_backend.page_heroes';

    protected string $routeBase = 'cms.page_heroes';

    protected string $label = 'Hero Section';

    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:page_heroes');
        $this->middleware('permission:page-hero-list', ['only' => ['index']]);
        $this->middleware('permission:page-hero-edit', ['only' => ['update']]);
    }

    public function index(Request $request)
    {
        $pages = PageHero::pages();
        $for = (string) $request->query('for');

        if (array_key_exists($for, $pages)) {
            $record = PageHero::where('page', $for)->first();

            return view($this->viewPath.'.edit', ['record' => $record, 'for' => $for, 'pageLabel' => $pages[$for]]);
        }

        $heroes = PageHero::query()->get()->keyBy('page');

        return view($this->viewPath.'.index', compact('pages', 'heroes'));
    }

    public function update(Request $request, string $page, PageHeroService $heroes)
    {
        $record = $heroes->saveHero($page, $request, Auth::id());

        return redirect()->route('cms.page_heroes.index', ['for' => $page])->with('messageupdate', 'Hero section for '.$record->page_label.' saved.');
    }
}
