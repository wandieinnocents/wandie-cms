<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class TourActivity extends Model
{
    use HasFactory,SoftDeletes, Loggable;
    protected $dates = ['deleted_at'];
}
