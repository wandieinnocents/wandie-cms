<?php

namespace App\Http\Controllers\Api\V1\Testimonials;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Testimonials\TestimonialService;

/** /api/v1/testimonials: logic in TestimonialService. */
class TestimonialController extends ContentApiController
{
    protected string $service = TestimonialService::class;
}
