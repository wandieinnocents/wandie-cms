<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\GoalService;

/** /api/v1/goals: logic in GoalService. */
class GoalController extends ContentApiController
{
    protected string $service = GoalService::class;
}
