<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\ProductRecordService;

/** /api/v1/admin/products: logic in ProductRecordService. */
class ProductController extends AdminApiController
{
    protected string $service = ProductRecordService::class;
}
