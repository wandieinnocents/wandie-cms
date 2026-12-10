<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectStaffPaymentRecordService;

/** /api/v1/admin/project-staff-payments: logic in ProjectStaffPaymentRecordService. */
class ProjectStaffPaymentController extends AdminApiController
{
    protected string $service = ProjectStaffPaymentRecordService::class;
}
