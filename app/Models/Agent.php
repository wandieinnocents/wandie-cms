<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;
    

    public function district(){
        return $this->belongsTo(District::class,'district_id','id');
    }

    public function county(){
        return $this->belongsTo(County::class,'county_id','id');
    }

    public function sub_county(){
        return $this->belongsTo(SubCounty::class,'sub_county_id','id');
    }

    public function parish(){
        return $this->belongsTo(Parish::class,'parish_id','id');
    }

    public function village(){
        return $this->belongsTo(Village::class,'village_id','id');
    }


}
