<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\HowWeWorkService;

/** /api/v1/how-we-work: logic in HowWeWorkService. */
class HowWeWorkController extends ContentApiController
{
    protected string $service = HowWeWorkService::class;
}
