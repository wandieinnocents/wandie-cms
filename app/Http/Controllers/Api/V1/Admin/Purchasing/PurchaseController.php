<?php

namespace App\Http\Controllers\Api\V1\Admin\Purchasing;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Purchasing\PurchaseRecordService;

/** /api/v1/admin/purchases: logic in PurchaseRecordService. */
class PurchaseController extends AdminApiController
{
    protected string $service = PurchaseRecordService::class;
}
