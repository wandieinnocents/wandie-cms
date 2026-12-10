<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itenary extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', // Make sure 'id' is included here
        'tour_id',
        'day_number',
        'time',
        'description',
        'created_by',
    ];

}
