<?php

namespace App\Http\Controllers\Api\V1\Admin\Sales;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Sales\QuotationRecordService;

/** /api/v1/admin/quotations: logic in QuotationRecordService. */
class QuotationController extends AdminApiController
{
    protected string $service = QuotationRecordService::class;
}
