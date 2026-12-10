<?php

namespace App\Http\Controllers\Api\V1\Admin\Sales;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Sales\PaymentMethodRecordService;

/** /api/v1/admin/payment-methods: logic in PaymentMethodRecordService. */
class PaymentMethodController extends AdminApiController
{
    protected string $service = PaymentMethodRecordService::class;
}
