<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\ImpactStatisticRequest;
use App\Models\ImpactStatistic;
use App\Services\Website\Content\ContentService;

/** Impact statistics ("1,200 farmers trained"). */
class ImpactStatisticService extends ContentService
{
    protected string $key = 'impact-statistics';

    protected string $model = ImpactStatistic::class;

    protected string $module = 'impact_statistics';

    protected array $search = ['label', 'description'];

    protected ?string $request = ImpactStatisticRequest::class;

    protected string $folder = 'impact_statistics';
}
