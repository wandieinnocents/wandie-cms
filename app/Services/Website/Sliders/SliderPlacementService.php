<?php

namespace App\Services\Website\Sliders;

use App\Http\Requests\Cms\SliderPlacementRequest;
use App\Models\SliderPlacement;
use App\Services\Website\Content\CategoryService;

/** Where sliders are shown. */
class SliderPlacementService extends CategoryService
{
    protected string $key = 'slider-placements';

    protected string $model = SliderPlacement::class;

    protected string $module = 'slider_placements';

    protected ?string $request = SliderPlacementRequest::class;

    protected array $uploads = [];

    protected string $folder = 'slider_placements';
}
