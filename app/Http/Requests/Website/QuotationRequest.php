<?php

namespace App\Http\Requests\Website;

use App\Services\Website\Shop\QuotationService;
use Illuminate\Foundation\Http\FormRequest;

/** The quote form (website and POST /api/v1/shop/quotations). */
class QuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** A switched-off shop answers 503 before the form is checked. */
    protected function prepareForValidation(): void
    {
        app(QuotationService::class)->ensureEnabled();
    }

    public function rules(): array
    {
        return [
            'customer.name' => ['required', 'string', 'max:190'],
            'customer.company' => ['nullable', 'string', 'max:190'],
            'customer.phone' => ['required', 'string', 'max:40', 'regex:/^[+0-9 ()\-]{9,18}$/'],
            'customer.email' => ['nullable', 'email', 'max:190'],
            'customer.type' => ['required', 'string', 'max:190'],
            'customer.location' => ['nullable', 'string', 'max:190'],
            'customer.budget' => ['nullable', 'string', 'max:120'],
            'customer.start' => ['nullable', 'date'],
            'customer.notes' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return ['customer.phone.regex' => 'Please enter a valid phone number.'];
    }

    public function attributes(): array
    {
        return [
            'customer.name' => 'full name', 'customer.phone' => 'phone number', 'customer.email' => 'email address',
            'customer.type' => 'what you need a quote for', 'customer.notes' => 'project description',
        ];
    }
}
