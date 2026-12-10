<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;


class Project extends Model
{
    use HasFactory,SoftDeletes;

    protected static function booted()
    {
        static::creating(function (Project $project) {
            if (empty($project->project_code)) {
                $project->project_code = app(\App\Services\Projects\ProjectCodeGenerator::class)->generate();
            }
        });

        static::saving(function (Project $project) {
            if ($project->isDirty('status_id') && $project->status_id) {
                // Query fresh rather than $project->status - a cached relation from an earlier
                // save on this same instance would still reflect the pre-change status.
                $status = Status::find($project->status_id);
                if ($status && $status->is_terminal && $status->slug === 'completed') {
                    if (empty($project->completed_date)) {
                        $project->completed_date = now();
                    }
                    $project->completed = true;
                }
            }
        });
    }

    public function project_category(){
        return $this->belongsTo(ProjectCategory::class);
    }

    public function client(){
        return $this->belongsTo(Client::class);
    }

    public function branch(){
        return $this->belongsTo(Branch::class);
    }

    public function project_manager(){
        return $this->belongsTo(User::class);
    }

    public function teamMembers(){
        return $this->belongsToMany(User::class, 'project_team')->withTimestamps();
    }

    public function tasks(){
        return $this->hasMany(ProjectTask::class);
    }

    public function status(){
        return $this->belongsTo(Status::class);
    }

    public function paymentDeposits(){
        return $this->hasMany(ProjectPaymentDeposits::class);
    }

    public function scopeMine($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('project_manager_id', $userId)
                ->orWhereHas('teamMembers', function ($q2) use ($userId) {
                    $q2->where('users.id', $userId);
                });
        });
    }

    /**
     * Percentage of the scheduled project period (start_date -> end_date) that has elapsed as of now.
     * Distinct from actual work completion - see getTaskCompletionProgressAttribute().
     */
    public function getTimelineProgressAttribute(): ?int
    {
        if (! $this->start_date || ! $this->end_date) {
            return null;
        }

        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);
        $now = Carbon::now();

        if ($start->equalTo($end)) {
            return $now->greaterThanOrEqualTo($start) ? 100 : 0;
        }

        if ($now->lessThan($start)) {
            return 0;
        }

        if ($now->greaterThanOrEqualTo($end)) {
            return 100;
        }

        $elapsed = $start->diffInMinutes($now);
        $total = $start->diffInMinutes($end);

        return (int) max(0, min(100, round(($elapsed / $total) * 100)));
    }

    /**
     * Percentage of this project's tasks that are in a terminal (done) status.
     * Null (not 0%) when the project has no tasks yet, so "no tasks" isn't shown as "0% done".
     */
    public function getTaskCompletionProgressAttribute(): ?int
    {
        $tasks = $this->relationLoaded('tasks') ? $this->tasks : $this->tasks()->with('taskStatus')->get();

        if ($tasks->isEmpty()) {
            return null;
        }

        $done = $tasks->filter(fn ($task) => optional($task->taskStatus)->is_terminal)->count();

        return (int) round(($done / $tasks->count()) * 100);
    }

    public function getHealthStatusAttribute(): ?string
    {
        return app(\App\Services\Projects\ProjectHealthService::class)->evaluate($this);
    }

    /**
     * Derived from summed Payment Deposits rather than the legacy manually-typed amount_paid column.
     * Uses a preloaded `amount_paid_sum` (via withSum, see ProjectService::get_all_projects()) when
     * available to avoid an extra query per row on listing pages; falls back to a live sum otherwise.
     */
    public function getAmountPaidAttribute()
    {
        if (array_key_exists('amount_paid_sum', $this->attributes)) {
            return (float) $this->attributes['amount_paid_sum'];
        }

        return (float) $this->paymentDeposits()->sum('deposit_amount');
    }

    public function getBalanceAttribute()
    {
        return (float) $this->project_full_amount - (float) $this->amount_paid;
    }
}
