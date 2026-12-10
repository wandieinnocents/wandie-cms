<?php

namespace App\Http\Controllers\Api\V1\Services;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Services\ServiceService;

/** /api/v1/services: logic in ServiceService. */
class ServiceController extends ContentApiController
{
    protected string $service = ServiceService::class;
}
