<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SliderPlacement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'slider_placements';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function sliders()
    {
        return $this->hasMany(Slider::class, 'slider_placement_id');
    }
}
