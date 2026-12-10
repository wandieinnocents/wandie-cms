<?php

namespace App\Http\Controllers\Api\V1\Projects;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Projects\ProjectCategoryService;

/** /api/v1/project-categories: logic in ProjectCategoryService. */
class ProjectCategoryController extends ContentApiController
{
    protected string $service = ProjectCategoryService::class;
}
