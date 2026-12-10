<?php

namespace App\Http\Controllers\Api\V1\Admin\Purchasing;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Purchasing\SupplierRecordService;

/** /api/v1/admin/suppliers: logic in SupplierRecordService. */
class SupplierController extends AdminApiController
{
    protected string $service = SupplierRecordService::class;
}
