<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectExpenseCategoryRecordService;

/** /api/v1/admin/project-expense-categories: logic in ProjectExpenseCategoryRecordService. */
class ProjectExpenseCategoryController extends AdminApiController
{
    protected string $service = ProjectExpenseCategoryRecordService::class;
}
