<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BannerPlacement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'banner_placements';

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

    public function banners()
    {
        return $this->hasMany(Banner::class, 'banner_placement_id');
    }
}
