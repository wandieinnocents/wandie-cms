<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('platform')->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'subdomain' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
            'admin_email' => ['required', 'email', 'max:190'],
            'custom_domain' => ['nullable', 'string', 'max:190', 'regex:/^(?!-)[a-z0-9.-]+\.[a-z]{2,}$/i'],
            'plan' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'subdomain.regex' => 'Use lowercase letters, numbers and single dashes only.',
            'custom_domain.regex' => 'Enter a bare domain such as www.example.com.',
        ];
    }
}
