<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'volunteer_applications';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'location',
        'skills',
        'availability',
        'area_of_interest',
        'motivation',
        'cv_file',
        'status',
        'notes',
    ];

    protected $casts = [

    ];
}
