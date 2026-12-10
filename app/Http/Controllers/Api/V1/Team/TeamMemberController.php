<?php

namespace App\Http\Controllers\Api\V1\Team;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Team\TeamMemberService;

/** /api/v1/team-members: logic in TeamMemberService. */
class TeamMemberController extends ContentApiController
{
    protected string $service = TeamMemberService::class;
}
