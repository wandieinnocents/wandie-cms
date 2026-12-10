<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectCategoryRecordService;

/** /api/v1/admin/project-categories: logic in ProjectCategoryRecordService. */
class ProjectCategoryController extends AdminApiController
{
    protected string $service = ProjectCategoryRecordService::class;
}
