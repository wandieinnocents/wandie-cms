<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Inventory\BrandRecordService;

/** /api/v1/admin/brands: logic in BrandRecordService. */
class BrandController extends AdminApiController
{
    protected string $service = BrandRecordService::class;
}
