<?php

namespace App\Http\Controllers\Api\V1\Engagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\VolunteerApplicationRequest;
use App\Services\Api\ApiResponse;
use App\Services\Website\Engagement\VolunteerApplicationService;
use Illuminate\Http\JsonResponse;

/** POST /api/v1/volunteering/applications: a volunteer application (multipart when a CV is attached). */
class VolunteerApplicationController extends Controller
{
    public function store(VolunteerApplicationRequest $request, VolunteerApplicationService $applications): JsonResponse
    {
        // "company_website" is a hidden honeypot field.
        if (! $request->filled('company_website')) {
            $applications->submit($request->validated(), $request->file('cv_file'));
        }

        return ApiResponse::success(null, $applications->thanks(), 201);
    }
}
