<?php

namespace App\Http\Controllers\Api\V1\Events;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Events\EventService;

/** /api/v1/events: logic in EventService. */
class EventController extends ContentApiController
{
    protected string $service = EventService::class;
}
