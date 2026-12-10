<?php

namespace App\Http\Controllers\Api\V1\Sliders;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Sliders\SliderService;

/** /api/v1/sliders: logic in SliderService. */
class SliderController extends ContentApiController
{
    protected string $service = SliderService::class;
}
