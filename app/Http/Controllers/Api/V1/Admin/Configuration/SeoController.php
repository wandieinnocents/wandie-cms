<?php

namespace App\Http\Controllers\Api\V1\Admin\Configuration;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Configuration\SeoRecordService;

/** /api/v1/admin/seo: logic in SeoRecordService. */
class SeoController extends AdminApiController
{
    protected string $service = SeoRecordService::class;
}
