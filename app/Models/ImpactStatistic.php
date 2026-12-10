<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImpactStatistic extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'impact_statistics';

    protected $fillable = [
        'label',
        'value',
        'suffix',
        'icon',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
