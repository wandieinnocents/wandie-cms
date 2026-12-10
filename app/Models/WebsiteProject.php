<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** A project shown on the website. Internal business projects stay in the Project model. */
class WebsiteProject extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'website_projects';

    protected $fillable = [
        'title',
        'slug',
        'website_project_category_id',
        'summary',
        'description',
        'image',
        'icon',
        'location',
        'progress',
        'start_date',
        'end_date',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(WebsiteProjectCategory::class, 'website_project_category_id');
    }

    public function images()
    {
        return $this->hasMany(WebsiteProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activities()
    {
        return $this->hasMany(WebsiteProjectActivity::class)->orderBy('sort_order')->orderBy('id');
    }

    protected static function booted()
    {
        // The rows go with the project's foreign key; the files need removing here.
        static::deleting(function (WebsiteProject $project) {
            if ($project->isForceDeleting()) {
                $project->removedImageFiles = $project->images()->pluck('file')->all();
            }
        });

        static::forceDeleted(function (WebsiteProject $project) {
            foreach ($project->removedImageFiles as $file) {
                delete_public_upload($file);
            }
        });
    }

    public array $removedImageFiles = [];

    public function seo()
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }
}
