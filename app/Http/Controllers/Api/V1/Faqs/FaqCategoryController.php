<?php

namespace App\Http\Controllers\Api\V1\Faqs;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Faqs\FaqCategoryService;

/** /api/v1/faq-categories: logic in FaqCategoryService. */
class FaqCategoryController extends ContentApiController
{
    protected string $service = FaqCategoryService::class;
}
