<?php

namespace App\Http\Controllers\Api\V1\Programs;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Programs\ProgramCategoryService;

/** /api/v1/program-categories: logic in ProgramCategoryService. */
class ProgramCategoryController extends ContentApiController
{
    protected string $service = ProgramCategoryService::class;
}
