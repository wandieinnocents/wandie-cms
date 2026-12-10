<?php

namespace App\Http\Controllers\Api\V1\Banners;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Banners\BannerService;

/** /api/v1/banners: logic in BannerService. */
class BannerController extends ContentApiController
{
    protected string $service = BannerService::class;
}
