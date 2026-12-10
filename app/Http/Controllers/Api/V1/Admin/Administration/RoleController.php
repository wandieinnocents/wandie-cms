<?php

namespace App\Http\Controllers\Api\V1\Admin\Administration;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Administration\RoleRecordService;

/** /api/v1/admin/roles: logic in RoleRecordService. */
class RoleController extends AdminApiController
{
    protected string $service = RoleRecordService::class;
}
