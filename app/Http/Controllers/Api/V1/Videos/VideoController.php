<?php

namespace App\Http\Controllers\Api\V1\Videos;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Videos\VideoService;

/** /api/v1/videos: logic in VideoService. */
class VideoController extends ContentApiController
{
    protected string $service = VideoService::class;
}
