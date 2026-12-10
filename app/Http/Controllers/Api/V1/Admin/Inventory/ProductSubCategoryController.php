<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\ProductSubCategoryRecordService;

/** /api/v1/admin/product-sub-categories: logic in ProductSubCategoryRecordService. */
class ProductSubCategoryController extends AdminApiController
{
    protected string $service = ProductSubCategoryRecordService::class;
}
