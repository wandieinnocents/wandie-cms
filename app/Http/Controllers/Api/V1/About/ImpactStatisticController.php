<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\ImpactStatisticService;

/** /api/v1/impact-statistics: logic in ImpactStatisticService. */
class ImpactStatisticController extends ContentApiController
{
    protected string $service = ImpactStatisticService::class;
}
