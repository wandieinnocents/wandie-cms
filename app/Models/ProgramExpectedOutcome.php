<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramExpectedOutcome extends Model
{
    protected $table = 'program_expected_outcomes';

    protected $fillable = ['program_id', 'title', 'sort_order'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
