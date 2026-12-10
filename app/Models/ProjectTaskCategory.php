<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectTaskCategory extends Model
{
    use HasFactory;
    public function project_tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }
}
