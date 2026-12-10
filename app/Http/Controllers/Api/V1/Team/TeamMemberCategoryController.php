<?php

namespace App\Http\Controllers\Api\V1\Team;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Team\TeamMemberCategoryService;

/** /api/v1/team-member-categories: logic in TeamMemberCategoryService. */
class TeamMemberCategoryController extends ContentApiController
{
    protected string $service = TeamMemberCategoryService::class;
}
