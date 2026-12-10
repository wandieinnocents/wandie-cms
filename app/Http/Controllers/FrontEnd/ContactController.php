<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The website's contact form. Messages are saved as Contact Inquiries for the admin. */
class ContactController extends Controller
{
    public const SUBJECTS = ['General enquiry', 'Order or delivery', 'Quotation', 'Site visit', 'Other'];

    public function store(Request $request): JsonResponse
    {
        // "website" is a hidden field people never see; automated senders fill it in.
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Thank you. Your message has been received.'], 201);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[+0-9 ()\-]{9,18}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'in:'.implode(',', self::SUBJECTS)],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        ContactInquiry::create($data + ['status' => 'new']);

        return response()->json(['message' => 'Thank you. Your message has been received.'], 201);
    }
}
