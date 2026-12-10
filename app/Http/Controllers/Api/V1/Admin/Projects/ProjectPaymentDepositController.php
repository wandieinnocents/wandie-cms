<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectPaymentDepositRecordService;

/** /api/v1/admin/project-payment-deposits: logic in ProjectPaymentDepositRecordService. */
class ProjectPaymentDepositController extends AdminApiController
{
    protected string $service = ProjectPaymentDepositRecordService::class;
}
