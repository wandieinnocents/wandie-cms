<?php

namespace App\Http\Requests\Website;

use App\Services\Website\Engagement\ContactInquiryService;
use Illuminate\Foundation\Http\FormRequest;

/** The public contact form (website and POST /api/v1/contact-feedback). */
class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[+0-9 ()\-]{9,18}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'in:'.implode(',', ContactInquiryService::SUBJECTS)],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Please enter a valid phone number.'];
    }
}
