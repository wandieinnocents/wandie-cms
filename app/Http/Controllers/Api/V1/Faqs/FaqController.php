<?php

namespace App\Http\Controllers\Api\V1\Faqs;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Faqs\FaqService;

/** /api/v1/faqs: logic in FaqService. */
class FaqController extends ContentApiController
{
    protected string $service = FaqService::class;
}
