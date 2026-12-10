<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Groups website projects. Internal business projects use ProjectCategory. */
class WebsiteProjectCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'website_project_categories';

    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function projects()
    {
        return $this->hasMany(WebsiteProject::class);
    }
}
