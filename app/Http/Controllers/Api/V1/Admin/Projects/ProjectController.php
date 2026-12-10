<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectRecordService;

/** /api/v1/admin/projects: logic in ProjectRecordService. */
class ProjectController extends AdminApiController
{
    protected string $service = ProjectRecordService::class;
}
