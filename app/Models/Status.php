<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Status extends Model
{
    use HasFactory, SoftDeletes;

    public function scopeProject($query)
    {
        return $query->where('type', 'project');
    }

    public function scopeTask($query)
    {
        return $query->where('type', 'task');
    }
}
