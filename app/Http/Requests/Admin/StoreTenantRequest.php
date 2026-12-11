<?php

namespace App\Http\Requests\Admin;

use App\Services\Platform\TenantManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('platform')->check();
    }

    public function rules(): array
    {
        // In the console the first Super Admin's password is typed in, not generated.
        return array_merge(TenantManager::provisionRules(), [
            'admin_name' => ['required', 'string', 'max:120'],
            'admin_password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);
    }

    public function messages(): array
    {
        return TenantManager::provisionMessages() + [
            'admin_password.confirmed' => 'The two passwords do not match.',
        ];
    }
}
