<?php

namespace App\Services\Website\Banners;

use App\Http\Requests\Cms\BannerPlacementRequest;
use App\Models\BannerPlacement;
use App\Services\Website\Content\CategoryService;

/** Where banners are shown. */
class BannerPlacementService extends CategoryService
{
    protected string $key = 'banner-placements';

    protected string $model = BannerPlacement::class;

    protected string $module = 'banner_placements';

    protected ?string $request = BannerPlacementRequest::class;

    protected array $uploads = [];

    protected string $folder = 'banner_placements';
}
