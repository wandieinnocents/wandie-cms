<?php

namespace App\Http\Controllers\Api\V1\Gallery;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Gallery\AlbumService;

/** /api/v1/gallery-albums: logic in AlbumService. */
class AlbumController extends ContentApiController
{
    protected string $service = AlbumService::class;
}
