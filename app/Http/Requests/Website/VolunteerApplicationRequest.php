<?php

namespace App\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

/** The volunteer form (website and POST /api/v1/volunteering/applications). */
class VolunteerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'area_of_interest' => ['nullable', 'string', 'max:255'],
            'availability' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:5000'],
            'motivation' => ['nullable', 'string', 'max:5000'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'cv_file.mimes' => 'Your CV must be a PDF or Word document.',
            'cv_file.max' => 'Your CV must be 5 MB or smaller.',
        ];
    }

    public function attributes(): array
    {
        return ['full_name' => 'full name', 'email' => 'email address', 'phone' => 'phone number', 'cv_file' => 'CV'];
    }
}
