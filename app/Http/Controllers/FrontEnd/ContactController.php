<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\ContactMessageRequest;
use App\Services\Website\Engagement\ContactInquiryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The website's contact form. Messages are saved as Contact Inquiries for the admin. */
class ContactController extends Controller
{
    public function store(Request $request, ContactInquiryService $inquiries): JsonResponse
    {
        // "website" is a hidden field people never see; automated senders fill it in.
        if (! filled($request->input('website'))) {
            $inquiries->submit(app(ContactMessageRequest::class)->validated());
        }

        return response()->json(['message' => ContactInquiryService::THANKS], 201);
    }
}
