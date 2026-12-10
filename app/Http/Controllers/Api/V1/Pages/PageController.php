<?php

namespace App\Http\Controllers\Api\V1\Pages;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Api\ApiResponse;
use App\Services\Website\Pages\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 *   GET /api/v1/pages          website pages that are switched on
 *   GET /api/v1/pages/{page}   a page's hero section and calls to action
 */
class PageController extends Controller
{
    public function __construct(private PageService $pages) {}

    public function index(): JsonResponse
    {
        return ApiResponse::success($this->pages->all());
    }

    public function show(Request $request, string $page): JsonResponse
    {
        $data = $this->pages->find($page);
        abort_unless($data, 404);
        $base = $request->getSchemeAndHttpHost();

        return ApiResponse::success([
            'page' => $data['page'],
            'label' => $data['label'],
            // Computed values first: on duplicate keys "+" keeps the left-hand one.
            'hero' => $data['hero'] ? $data['hero_extra'] + ContentResource::record($data['hero'], $base) : null,
            'call_to_actions' => array_map(
                fn ($cta) => $cta['extra'] + ContentResource::record($cta['record'], $base),
                $data['call_to_actions'],
            ),
        ]);
    }
}
