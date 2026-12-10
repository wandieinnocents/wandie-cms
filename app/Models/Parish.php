<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parish extends Model
{
    /** @var string */
    use HasFactory;

    public function sub_county(){
        return $this->belongsTo(SubCounty::class,'sub_county_id','id');
    }
}

