<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DownloadResource extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'download_resources';

    protected $fillable = [
        'title',
        'description',
        'resource_category_id',
        'featured_image',
        'file',
        'file_type',
        'file_size',
        'download_count',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function resourceCategory()
    {
        return $this->belongsTo(ResourceCategory::class, 'resource_category_id');
    }
}
