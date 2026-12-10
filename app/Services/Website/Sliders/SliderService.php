<?php

namespace App\Services\Website\Sliders;

use App\Http\Requests\Cms\SliderRequest;
use App\Models\Slider;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Builder;

/** Homepage and page sliders. */
class SliderService extends ContentService
{
    protected string $key = 'sliders';

    protected string $model = Slider::class;

    protected string $module = 'sliders';

    protected array $with = ['placement:id,name,slug'];

    protected array $filters = ['placement' => 'placement.slug'];

    protected array $search = ['title', 'subtitle'];

    protected ?string $request = SliderRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'sliders';

    /** Within their dates, with an image, in an active placement. */
    protected function publicScope(Builder $query): void
    {
        $this->scopeRunning($query)->whereNotNull('image')
            ->whereHas('placement', fn ($p) => $p->where('is_active', true));
    }
}
