<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    /** @var string */
    use HasFactory;

    public function parish(){
        return $this->belongsTo(Parish::class,'parish_id','id');
    }
}

