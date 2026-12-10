<?php

namespace App\Http\Controllers\BackEnd\PageHeroes;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\PageHero;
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

    public function update(Request $request, string $page)
    {
        abort_unless(array_key_exists($page, PageHero::pages()), 404);
        $record = PageHero::firstOrNew(['page' => $page]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ] + ($page === 'home' ? $this->homepageRules() + $this->imageSettingRules() : []), [], [
            'button1_text' => 'button 1 title', 'button1_url' => 'button 1 link',
            'button2_text' => 'button 2 title', 'button2_url' => 'button 2 link',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/page_heroes', $record->exists ? $record->getAttributes() : []);

        if ($request->boolean('remove_image') && ! $request->hasFile('image') && $record->image) {
            delete_public_upload($record->image);
            $data['image'] = null;
        }

        $record->fill($data);
        if (! $record->exists) {
            $record->created_by = Auth::id();
        }
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.page_heroes.index', ['for' => $page])->with('messageupdate', 'Hero section for '.$record->page_label.' saved.');
    }

    /** Background photo adjustments (shade, brightness, zoom, focus...) for the homepage hero. */
    private function imageSettingRules(): array
    {
        $rules = ['image_settings' => ['nullable', 'array']];
        foreach (PageHero::IMAGE_ADJUSTMENTS as $key => [, $min, $max]) {
            $rules['image_settings.'.$key] = ['nullable', 'integer', 'between:'.$min.','.$max];
        }

        return $rules;
    }

    /** The homepage hero also has a description, rotating words and two buttons. */
    private function homepageRules(): array
    {
        $link = ['nullable', 'string', 'max:2048', 'regex:/^(\/|#|https?:\/\/|www\.|tel:|mailto:)/i'];

        return [
            'description' => ['nullable', 'string', 'max:2000'],
            'highlight_words' => ['nullable', 'string', 'max:500'],
            'button1_text' => ['nullable', 'required_with:button1_url', 'string', 'max:60'],
            'button1_url' => array_merge($link, ['required_with:button1_text']),
            'button2_text' => ['nullable', 'required_with:button2_url', 'string', 'max:60'],
            'button2_url' => array_merge($link, ['required_with:button2_text']),
        ];
    }
}
