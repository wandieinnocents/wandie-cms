<?php

namespace App\Http\Requests\Cms;

use Illuminate\Support\Str;

/** Validation for Program records (admin and content API). Generated from the admin controller's rules. */
class ProgramRequest extends CmsRecordRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title')))]);
    }

    protected function storeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:programs,slug'],
            'program_category_id' => ['required', 'integer', 'exists:program_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'objective' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'areas_of_focus' => ['nullable', 'array', 'max:100'],
            'areas_of_focus.*' => ['nullable', 'string', 'max:1000'],
            'expected_outcomes' => ['nullable', 'array', 'max:100'],
            'expected_outcomes.*' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function updateRules($id): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:programs,slug,'.$id],
            'program_category_id' => ['required', 'integer', 'exists:program_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'objective' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'areas_of_focus' => ['nullable', 'array', 'max:100'],
            'areas_of_focus.*' => ['nullable', 'string', 'max:1000'],
            'expected_outcomes' => ['nullable', 'array', 'max:100'],
            'expected_outcomes.*' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'areas_of_focus.*.max' => 'Each area of focus can be up to 1000 characters.',
            'expected_outcomes.*.max' => 'Each expected outcome can be up to 1000 characters.',
        ];
    }

    public function attributes(): array
    {
        return [
            'sort_order' => 'display order',
        ];
    }
}
