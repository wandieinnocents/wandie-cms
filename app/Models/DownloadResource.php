<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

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

    /** The name the file is saved under: the title, with the extension of $source. */
    public function downloadName(string $source): string
    {
        $extension = pathinfo($source, PATHINFO_EXTENSION);

        return (Str::slug((string) $this->title) ?: 'resource-'.$this->id).($extension !== '' ? '.'.$extension : '');
    }

    public function resourceCategory()
    {
        return $this->belongsTo(ResourceCategory::class, 'resource_category_id');
    }
}
