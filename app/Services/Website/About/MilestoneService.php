<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\MilestoneRequest;
use App\Models\Milestone;
use App\Services\Website\Content\ContentService;

/** Milestones (Organization > Milestones). */
class MilestoneService extends ContentService
{
    protected string $key = 'milestones';

    protected string $model = Milestone::class;

    protected string $module = 'milestones';

    protected array $search = ['title', 'description'];

    protected array $sortable = ['sort_order', 'year', 'id'];

    protected ?string $request = MilestoneRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'milestones';
}
