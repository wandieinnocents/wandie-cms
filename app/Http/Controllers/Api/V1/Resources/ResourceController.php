<?php

namespace App\Http\Controllers\Api\V1\Resources;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Resources\ResourceService;

/** /api/v1/resources: logic in ResourceService. */
class ResourceController extends ContentApiController
{
    protected string $service = ResourceService::class;
}
