<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class County extends Model
{
    /** @var string */
    use HasFactory;

    public function district(){
        //local_key_id //foreign_key_id
        return $this->belongsTo(District::class,'district_id','id');
    }
}

