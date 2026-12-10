<?php

namespace App\Http\Controllers\Api\V1\Sliders;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Sliders\SliderPlacementService;

/** /api/v1/slider-placements: logic in SliderPlacementService. */
class SliderPlacementController extends ContentApiController
{
    protected string $service = SliderPlacementService::class;
}
