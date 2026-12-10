<?php

namespace App\Services\Website\Engagement;

use App\Models\VolunteerApplication;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Volunteer applications, saved to Engagement > Volunteer Applications. */
class VolunteerApplicationService
{
    /** @param  array  $data  validated App\Http\Requests\Website\VolunteerApplicationRequest data */
    public function submit(array $data, ?UploadedFile $cv = null): VolunteerApplication
    {
        unset($data['cv_file']);
        if ($cv) {
            // Kept outside public/ because a CV holds personal data.
            $data['cv_file'] = Storage::disk('local')->putFile('volunteer_cvs', $cv);
        }

        return VolunteerApplication::create($data + ['status' => 'new']);
    }

    public function thanks(): string
    {
        $site = company_profile()->company_name ?: 'us';

        return "Thank you. Your volunteer application has been sent to {$site}. The team will be in touch.";
    }
}
