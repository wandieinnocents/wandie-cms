<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One photo of the Photo Gallery (the photo is in cover_image), filed in an album (GalleryCategory). */
class GalleryAlbum extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gallery_albums';

    protected $fillable = [
        'title',
        'slug',
        'gallery_category_id',
        'description',
        'cover_image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function galleryCategory()
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }
}
