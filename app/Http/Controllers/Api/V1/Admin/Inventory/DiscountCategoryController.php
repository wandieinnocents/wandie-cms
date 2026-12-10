<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\DiscountCategoryRecordService;

/** /api/v1/admin/discount-categories: logic in DiscountCategoryRecordService. */
class DiscountCategoryController extends AdminApiController
{
    protected string $service = DiscountCategoryRecordService::class;
}
