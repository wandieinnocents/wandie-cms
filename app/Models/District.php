<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
// login activity
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class District extends Model
{
    /** @var string */
    use HasFactory, Loggable;
    // protected $dates = ['deleted_at'];

    public function counties()
    {
        return $this->hasMany(County::class);
    }
}

