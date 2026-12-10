<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\CoreValueService;

/** /api/v1/core-values: logic in CoreValueService. */
class CoreValueController extends ContentApiController
{
    protected string $service = CoreValueService::class;
}
