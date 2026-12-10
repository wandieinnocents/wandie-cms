<?php

namespace App\Services\Projects;

use App\Models\Project;
use Carbon\Carbon;

class ProjectHealthService
{
    /**
     * Point drift between timeline progress and task completion beyond which a project is flagged At Risk.
     */
    const AT_RISK_DRIFT_THRESHOLD = 25;

    public function evaluate(Project $project): ?string
    {
        $status = $project->status;

        // Health only applies to active work - a Completed/Cancelled project has no health badge.
        if ($status && $status->is_terminal) {
            return null;
        }

        if ($project->end_date && Carbon::parse($project->end_date)->isPast()) {
            return 'Overdue';
        }

        $hasOverdueTask = $project->tasks()
            ->with('taskStatus')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->get()
            ->contains(fn ($task) => ! optional($task->taskStatus)->is_terminal);

        if ($hasOverdueTask) {
            return 'Overdue';
        }

        $timelineProgress = $project->timeline_progress;
        $taskCompletionProgress = $project->task_completion_progress;

        if ($timelineProgress !== null && $taskCompletionProgress !== null
            && ($timelineProgress - $taskCompletionProgress) > self::AT_RISK_DRIFT_THRESHOLD) {
            return 'At Risk';
        }

        if ($status && $status->slug === 'on-hold') {
            return 'At Risk';
        }

        return 'On Track';
    }
}
