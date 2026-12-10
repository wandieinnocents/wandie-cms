<?php

namespace App\Http\Controllers\Api\V1\Services;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Services\ServiceCategoryService;

/** /api/v1/service-categories: logic in ServiceCategoryService. */
class ServiceCategoryController extends ContentApiController
{
    protected string $service = ServiceCategoryService::class;
}
