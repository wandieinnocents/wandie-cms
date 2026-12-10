<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectTaskCategoryRecordService;

/** /api/v1/admin/project-task-categories: logic in ProjectTaskCategoryRecordService. */
class ProjectTaskCategoryController extends AdminApiController
{
    protected string $service = ProjectTaskCategoryRecordService::class;
}
