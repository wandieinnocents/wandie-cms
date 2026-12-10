<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Volunteer page and its form. The form's fields are the volunteer_applications columns and
 * are saved as sent to Engagement > Volunteer Applications. main.js sends the form as JSON;
 * without JavaScript it falls back to a normal post.
 */
class VolunteerController extends Controller
{
    private const THANKS = 'Thank you. Your volunteer application has been sent to AGIIF. The team will be in touch.';

    public function create()
    {
        return view('frontend.pages_frontend.volunteer');
    }

    public function store(Request $request)
    {
        // Filled only by bots: look successful, save nothing.
        if ($request->filled('company_website')) {
            return $this->sent($request);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'area_of_interest' => ['nullable', 'string', 'max:255'],
            'availability' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:5000'],
            'motivation' => ['nullable', 'string', 'max:5000'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ], [
            'cv_file.mimes' => 'Your CV must be a PDF or Word document.',
            'cv_file.max' => 'Your CV must be 5 MB or smaller.',
        ], [
            'full_name' => 'full name',
            'email' => 'email address',
            'phone' => 'phone number',
            'cv_file' => 'CV',
        ]);

        unset($data['cv_file']);
        if ($request->hasFile('cv_file')) {
            // Kept outside public/ because a CV holds personal data.
            $data['cv_file'] = Storage::disk('local')->putFile('volunteer_cvs', $request->file('cv_file'));
        }

        VolunteerApplication::create($data + ['status' => 'new']);

        return $this->sent($request);
    }

    private function sent(Request $request)
    {
        return $request->expectsJson()
            ? response()->json(['message' => self::THANKS], 201)
            : redirect()->route('volunteer.create')->with('public_success', self::THANKS);
    }
}
