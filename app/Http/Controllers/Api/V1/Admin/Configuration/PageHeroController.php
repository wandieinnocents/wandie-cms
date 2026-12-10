<?php

namespace App\Http\Controllers\Api\V1\Admin\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Api\ApiResponse;
use App\Services\Website\Pages\PageHeroService;
use Illuminate\Http\Request;

/**
 * Back-office API for hero sections (one per website page):
 *   GET        /api/v1/admin/page-heroes         every page with its hero, active or not
 *   PUT|PATCH  /api/v1/admin/page-heroes/{page}  PATCH keeps fields left out; PUT replaces the form
 * Visitors read heroes at /api/v1/page-heroes. Logic: PageHeroService (shared with the admin screen).
 */
class PageHeroController extends Controller
{
    public function __construct(private PageHeroService $heroes) {}

    public function index(Request $request)
    {
        $this->heroes->authorizeHeroEdit($request->user(), 'list');
        $base = $request->getSchemeAndHttpHost();

        return ApiResponse::success(array_map(fn (array $row) => [
            'page' => $row['page'],
            'label' => $row['label'],
            'hero' => $row['hero'] ? ContentResource::record($row['hero'], $base) : null,
        ], $this->heroes->allHeroes()));
    }

    public function update(Request $request, string $page)
    {
        $this->heroes->authorizeHeroEdit($request->user(), 'edit');
        $hero = $this->heroes->saveHero($page, $request, $request->user()->id, partial: $request->isMethod('patch'));

        return ApiResponse::success(ContentResource::record($hero, $request->getSchemeAndHttpHost()), 'Saved.');
    }
}
