<?php

namespace App\Http\Controllers\Api\V1\Gallery;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Gallery\PhotoService;

/** /api/v1/gallery: logic in PhotoService. */
class PhotoController extends ContentApiController
{
    protected string $service = PhotoService::class;
}
