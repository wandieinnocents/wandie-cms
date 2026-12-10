<?php

namespace App\Services\Website\Banners;

use App\Http\Requests\Cms\BannerRequest;
use App\Models\Banner;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Builder;

/** Banners. */
class BannerService extends ContentService
{
    protected string $key = 'banners';

    protected string $model = Banner::class;

    protected string $module = 'banners';

    protected array $with = ['placement:id,name,slug'];

    protected array $filters = ['placement' => 'placement.slug'];

    protected array $search = ['title', 'subtitle'];

    protected ?string $request = BannerRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'banners';

    /** Within their dates, in an active placement. */
    protected function publicScope(Builder $query): void
    {
        $this->scopeRunning($query)
            ->whereHas('placement', fn ($p) => $p->where('is_active', true));
    }
}
