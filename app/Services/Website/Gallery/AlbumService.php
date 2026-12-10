<?php

namespace App\Services\Website\Gallery;

use App\Http\Requests\Cms\GalleryCategoryRequest;
use App\Models\GalleryCategory;
use App\Services\Website\Content\CategoryService;

/** Gallery albums. (The model is named GalleryCategory.) */
class AlbumService extends CategoryService
{
    protected string $key = 'gallery-albums';

    protected string $model = GalleryCategory::class;

    protected string $module = 'gallery_categories';

    protected ?string $request = GalleryCategoryRequest::class;

    protected string $folder = 'gallery_categories';
}
