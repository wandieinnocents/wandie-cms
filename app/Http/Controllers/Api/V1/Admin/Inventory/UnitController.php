<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\UnitRecordService;

/** /api/v1/admin/units: logic in UnitRecordService. */
class UnitController extends AdminApiController
{
    protected string $service = UnitRecordService::class;
}
