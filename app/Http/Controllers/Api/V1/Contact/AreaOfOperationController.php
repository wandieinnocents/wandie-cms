<?php

namespace App\Http\Controllers\Api\V1\Contact;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Contact\AreaOfOperationService;

/** /api/v1/areas-of-operation: logic in AreaOfOperationService. */
class AreaOfOperationController extends ContentApiController
{
    protected string $service = AreaOfOperationService::class;
}
