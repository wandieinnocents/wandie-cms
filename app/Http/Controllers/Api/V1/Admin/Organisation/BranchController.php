<?php

namespace App\Http\Controllers\Api\V1\Admin\Organisation;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Organisation\BranchRecordService;

/** /api/v1/admin/branches: logic in BranchRecordService. */
class BranchController extends AdminApiController
{
    protected string $service = BranchRecordService::class;
}
