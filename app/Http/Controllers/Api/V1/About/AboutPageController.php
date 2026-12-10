<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Api\ApiResponse;
use App\Services\Website\About\AboutPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** GET /api/v1/about: background, mission & vision, current goal and core values. */
class AboutPageController extends Controller
{
    public function show(Request $request, AboutPageService $about): JsonResponse
    {
        return ApiResponse::success(ContentResource::value($about->summary(), $request->getSchemeAndHttpHost()));
    }
}
