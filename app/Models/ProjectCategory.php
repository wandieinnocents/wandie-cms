<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectCategory extends Model
{
    use HasFactory;
    use SoftDeletes;
    public function projects()
    {
        // return $this->hasMany(Project::class);
        return $this->hasMany(Project::class)->withoutTrashed();

    }
}
