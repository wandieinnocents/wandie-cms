<?php

namespace App\Services\Website\Team;

use App\Http\Requests\Cms\TeamMemberRequest;
use App\Models\TeamMember;
use App\Services\Website\Content\ContentService;

/** Team members (Organization > Team). */
class TeamMemberService extends ContentService
{
    protected string $key = 'team-members';

    protected string $model = TeamMember::class;

    protected string $module = 'team_members';

    protected array $with = ['category:id,name,slug', 'department:id,name,slug'];

    protected array $filters = ['category' => 'category.slug', 'department' => 'department.slug', 'leadership' => 'is_leadership'];

    protected array $search = ['name', 'position', 'bio'];

    protected array $sortable = ['sort_order', 'name', 'id'];

    protected ?string $request = TeamMemberRequest::class;

    protected array $uploads = ['photo'];

    protected string $folder = 'team_members';

    protected array $booleans = ['is_leadership', 'is_active'];
}
