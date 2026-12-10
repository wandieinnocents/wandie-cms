<?php

namespace App\Http\Controllers\Api\V1\Banners;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Banners\BannerPlacementService;

/** /api/v1/banner-placements: logic in BannerPlacementService. */
class BannerPlacementController extends ContentApiController
{
    protected string $service = BannerPlacementService::class;
}
