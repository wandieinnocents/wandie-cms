<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\ProductCategoryRecordService;

/** /api/v1/admin/product-categories: logic in ProductCategoryRecordService. */
class ProductCategoryController extends AdminApiController
{
    protected string $service = ProductCategoryRecordService::class;
}
