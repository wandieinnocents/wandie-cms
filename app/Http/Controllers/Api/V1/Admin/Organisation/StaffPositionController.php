<?php

namespace App\Http\Controllers\Api\V1\Admin\Organisation;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Organisation\StaffPositionRecordService;

/** /api/v1/admin/staff-positions: logic in StaffPositionRecordService. */
class StaffPositionController extends AdminApiController
{
    protected string $service = StaffPositionRecordService::class;
}
