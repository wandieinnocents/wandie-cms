<?php

namespace App\Services\Website\Gallery;

use App\Http\Requests\Cms\GalleryAlbumRequest;
use App\Models\GalleryAlbum;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Builder;

/** Gallery photos. (The model is named GalleryAlbum; each record is one photo.) */
class PhotoService extends ContentService
{
    protected string $key = 'gallery';

    protected string $model = GalleryAlbum::class;

    protected string $module = 'gallery';

    protected ?string $slug = 'slug';

    protected array $with = ['galleryCategory:id,name,slug'];

    protected array $filters = ['album' => 'galleryCategory.slug'];

    protected array $search = ['title', 'description'];

    protected array $sortable = ['sort_order', 'title', 'id'];

    protected ?string $request = GalleryAlbumRequest::class;

    protected array $uploads = ['cover_image'];

    protected string $folder = 'gallery';

    /** Only photos in an active album. */
    protected function publicScope(Builder $query): void
    {
        $query->whereHas('galleryCategory', fn ($album) => $album->where('is_active', true));
    }
}
