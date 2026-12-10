<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\ProductDiscountRecordService;

/** /api/v1/admin/product-discounts: logic in ProductDiscountRecordService. */
class ProductDiscountController extends AdminApiController
{
    protected string $service = ProductDiscountRecordService::class;
}
