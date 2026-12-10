<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\MilestoneService;

/** /api/v1/milestones: logic in MilestoneService. */
class MilestoneController extends ContentApiController
{
    protected string $service = MilestoneService::class;
}
