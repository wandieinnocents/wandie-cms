<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Projects\ProjectService;

/** /api/v1/projects: logic in ProjectService. */
class ProjectController extends ContentApiController
{
    protected string $service = ProjectService::class;
}
