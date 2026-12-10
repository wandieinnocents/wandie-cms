<?php

namespace App\Http\Requests\Admin;

use App\Services\Platform\TenantManager;
use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('platform')->check();
    }

    public function rules(): array
    {
        return TenantManager::provisionRules();
    }

    public function messages(): array
    {
        return TenantManager::provisionMessages();
    }
}
