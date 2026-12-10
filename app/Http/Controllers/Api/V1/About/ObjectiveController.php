<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\ObjectiveService;

/** /api/v1/objectives: logic in ObjectiveService. */
class ObjectiveController extends ContentApiController
{
    protected string $service = ObjectiveService::class;
}
