<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ProjectTask extends Model
{
    use HasFactory;

    public function project_task_category()
    {
        return $this->belongsTo(ProjectTaskCategory::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignees()
    {
        return $this->belongsToMany(User::class, 'project_task_assignees')->withTimestamps();
    }

    /**
     * Named taskStatus (not status) because `status` is already a legacy integer column on this table -
     * an Eloquent relation named the same as a real column would be silently shadowed by the column value.
     */
    public function taskStatus()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
