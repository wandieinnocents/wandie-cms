<?php

namespace App\Http\Controllers\Api\V1\Events;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Events\EventCategoryService;

/** /api/v1/event-categories: logic in EventCategoryService. */
class EventCategoryController extends ContentApiController
{
    protected string $service = EventCategoryService::class;
}
