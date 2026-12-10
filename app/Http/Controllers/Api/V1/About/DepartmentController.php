<?php

namespace App\Http\Controllers\Api\V1\About;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\About\DepartmentService;

/** /api/v1/departments: logic in DepartmentService. */
class DepartmentController extends ContentApiController
{
    protected string $service = DepartmentService::class;
}
