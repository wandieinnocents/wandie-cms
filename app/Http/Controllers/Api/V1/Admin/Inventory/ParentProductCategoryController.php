<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\ParentProductCategoryRecordService;

/** /api/v1/admin/parent-product-categories: logic in ParentProductCategoryRecordService. */
class ParentProductCategoryController extends AdminApiController
{
    protected string $service = ParentProductCategoryRecordService::class;
}
