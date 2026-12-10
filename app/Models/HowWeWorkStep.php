<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One step in the About page's "How We Work" section. */
class HowWeWorkStep extends Model
{
    use SoftDeletes;

    protected $table = 'how_we_work_steps';

    protected $fillable = ['title', 'subtitle', 'icon', 'image', 'is_active', 'sort_order', 'seed_key'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeShown($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
