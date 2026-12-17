<?php

namespace App\Http\Controllers\Api\V1\Engagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\ContactMessageRequest;
use App\Services\Api\ApiResponse;
use App\Services\Website\Engagement\ContactInquiryService;
use Illuminate\Http\JsonResponse;

/** POST /api/v1/contact-feedback: a visitor's message. Subjects: GET /api/v1/contact-feedback/subjects. */
class ContactInquiryController extends Controller
{
    public function subjects(): JsonResponse
    {
        return ApiResponse::success(['subjects' => ContactInquiryService::SUBJECTS]);
    }

    public function store(ContactMessageRequest $request, ContactInquiryService $inquiries): JsonResponse
    {
        // "website" is a hidden honeypot field; automated senders fill it in.
        if (! filled($request->input('website'))) {
            $inquiries->submit($request->validated());
        }

        return ApiResponse::success(null, ContactInquiryService::THANKS, 201);
    }
}
