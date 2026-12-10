<?php

namespace App\Http\Controllers\Api\V1\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Http\Resources\V1\SiteResource;
use App\Services\Api\ApiResponse;
use App\Services\Website\Configuration\SiteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** GET /api/v1/site: name, profile, SEO, branding, contact details, social links, footer. */
class SiteController extends Controller
{
    public function show(Request $request, SiteService $site): JsonResponse
    {
        return ApiResponse::success(
            (new SiteResource($site->identity()))->resolve($request)
            + ContentResource::value($site->layout(), $request->getSchemeAndHttpHost())
        );
    }
}
