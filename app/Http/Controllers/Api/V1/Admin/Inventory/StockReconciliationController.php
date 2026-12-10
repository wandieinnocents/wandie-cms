<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\StockReconciliationRecordService;

/** /api/v1/admin/stock-reconciliations: logic in StockReconciliationRecordService. */
class StockReconciliationController extends AdminApiController
{
    protected string $service = StockReconciliationRecordService::class;
}
