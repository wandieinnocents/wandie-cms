<?php

namespace App\Http\Controllers\Api\V1\Admin\Administration;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Administration\UserRecordService;

/** /api/v1/admin/users: logic in UserRecordService. */
class UserController extends AdminApiController
{
    protected string $service = UserRecordService::class;
}
