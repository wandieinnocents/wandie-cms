<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectStaffPaymentBudgetRecordService;

/** /api/v1/admin/project-staff-payment-budgets: logic in ProjectStaffPaymentBudgetRecordService. */
class ProjectStaffPaymentBudgetController extends AdminApiController
{
    protected string $service = ProjectStaffPaymentBudgetRecordService::class;
}
