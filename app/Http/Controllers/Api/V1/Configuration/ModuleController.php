<?php

namespace App\Http\Controllers\Api\V1\Configuration;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiResponse;
use App\Services\Website\Content\ContentRegistry;
use Illuminate\Http\JsonResponse;

/** GET /api/v1/modules: the content modules switched on for this site, with their filters. */
class ModuleController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success(collect(ContentRegistry::all())
            ->filter->enabled()
            ->map->describe()
            ->values());
    }
}
