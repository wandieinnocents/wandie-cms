<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\GoalRequest;
use App\Models\Goal;
use App\Services\Website\Content\ContentService;
use Illuminate\Support\Collection;

/** Goals (Organization > Goals). */
class GoalService extends ContentService
{
    protected string $key = 'goals';

    protected string $model = Goal::class;

    protected string $module = 'goals';

    protected array $search = ['title', 'description'];

    protected ?string $request = GoalRequest::class;

    protected string $folder = 'goals';

    /** Active goals in display order. */
    public function active(): Collection
    {
        return Goal::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }

    /** The most recently added active goal: the one shown as "Our goal" on the website. */
    public function latest(): ?Goal
    {
        return Goal::where('is_active', true)->latest()->latest('id')->first();
    }
}
