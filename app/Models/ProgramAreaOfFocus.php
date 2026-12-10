<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramAreaOfFocus extends Model
{
    protected $table = 'program_areas_of_focus';

    protected $fillable = ['program_id', 'title', 'sort_order'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
