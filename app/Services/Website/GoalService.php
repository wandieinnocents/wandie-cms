<?php

namespace App\Services\Website;

use App\Models\Goal;
use Illuminate\Support\Collection;

/** Goals (Organization > Goals). */
class GoalService
{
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
