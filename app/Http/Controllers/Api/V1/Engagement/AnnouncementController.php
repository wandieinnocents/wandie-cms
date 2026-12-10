<?php

namespace App\Http\Controllers\Api\V1\Engagement;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Engagement\AnnouncementService;

/** /api/v1/announcements: logic in AnnouncementService. */
class AnnouncementController extends ContentApiController
{
    protected string $service = AnnouncementService::class;
}
