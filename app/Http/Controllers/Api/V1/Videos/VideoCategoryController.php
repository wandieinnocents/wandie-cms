<?php

namespace App\Http\Controllers\Api\V1\Videos;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Videos\VideoCategoryService;

/** /api/v1/video-categories: logic in VideoCategoryService. */
class VideoCategoryController extends ContentApiController
{
    protected string $service = VideoCategoryService::class;
}
