<?php

namespace App\Http\Controllers\Api\V1\Partners;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Partners\PartnerCategoryService;

/** /api/v1/partner-categories: logic in PartnerCategoryService. */
class PartnerCategoryController extends ContentApiController
{
    protected string $service = PartnerCategoryService::class;
}
