<?php

namespace App\Services\Website\Team;

use App\Http\Requests\Cms\TeamMemberCategoryRequest;
use App\Models\TeamMemberCategory;
use App\Services\Website\Content\CategoryService;

/** Team member categories. */
class TeamMemberCategoryService extends CategoryService
{
    protected string $key = 'team-member-categories';

    protected string $model = TeamMemberCategory::class;

    protected string $module = 'team_member_categories';

    protected ?string $request = TeamMemberCategoryRequest::class;

    protected string $folder = 'team_member_categories';
}
