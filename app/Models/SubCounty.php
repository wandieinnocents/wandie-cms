<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCounty extends Model
{
    /** @var string */
    use HasFactory;

    public function county(){
        return $this->belongsTo(County::class,'county_id','id');
    }
}

