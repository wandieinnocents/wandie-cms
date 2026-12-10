<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectExpenseRecordService;

/** /api/v1/admin/project-expenses: logic in ProjectExpenseRecordService. */
class ProjectExpenseController extends AdminApiController
{
    protected string $service = ProjectExpenseRecordService::class;
}
