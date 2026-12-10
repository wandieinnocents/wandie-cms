<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\StatusRecordService;

/** /api/v1/admin/project-statuses: logic in StatusRecordService. */
class ProjectStatusController extends AdminApiController
{
    protected string $service = StatusRecordService::class;
}
