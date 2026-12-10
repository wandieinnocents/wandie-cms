<?php

namespace App\Http\Controllers\Api\V1\Programs;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Programs\ProgramService;

/** /api/v1/programs: logic in ProgramService. */
class ProgramController extends ContentApiController
{
    protected string $service = ProgramService::class;
}
