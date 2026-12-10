<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogSubCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'blog_sub_categories';

    protected $fillable = [
        'name',
        'slug',
        'blog_category_id',
        'image',
        'description',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'blog_sub_category_id');
    }
}
