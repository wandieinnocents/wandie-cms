<?php

namespace App\Http\Controllers\Api\V1\Resources;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Resources\ResourceCategoryService;

/** /api/v1/resource-categories: logic in ResourceCategoryService. */
class ResourceCategoryController extends ContentApiController
{
    protected string $service = ResourceCategoryService::class;
}
