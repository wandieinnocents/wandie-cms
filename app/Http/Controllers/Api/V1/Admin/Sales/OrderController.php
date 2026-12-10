<?php

namespace App\Http\Controllers\Api\V1\Admin\Sales;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Sales\OrderRecordService;

/** /api/v1/admin/orders: logic in OrderRecordService. */
class OrderController extends AdminApiController
{
    protected string $service = OrderRecordService::class;
}
