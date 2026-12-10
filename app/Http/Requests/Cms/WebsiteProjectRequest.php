<?php

namespace App\Http\Requests\Cms;

use Illuminate\Support\Str;

/** Validation for website Projects (admin and content API), with gallery images and activities. */
class WebsiteProjectRequest extends CmsRecordRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title')))]);

        // Activity rows the admin left completely blank are dropped, not rejected.
        $rows = array_filter((array) $this->input('activities', []), function ($row) {
            return is_array($row) && (filled($row['title'] ?? null) || filled($row['description'] ?? null) || filled($row['activity_date'] ?? null));
        });
        $this->merge(['activities' => array_values($rows)]);
    }

    protected function storeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:website_projects,slug'],
            'website_project_category_id' => ['required', 'integer', 'exists:website_project_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'activities' => ['nullable', 'array', 'max:100'],
            'activities.*.id' => ['nullable', 'integer'],
            'activities.*.title' => ['required', 'string', 'max:255'],
            'activities.*.description' => ['nullable', 'string', 'max:5000'],
            'activities.*.activity_date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'icon' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'progress' => ['required', 'in:planned,ongoing,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function updateRules($id): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:website_projects,slug,'.$id],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer'],
            'website_project_category_id' => ['required', 'integer', 'exists:website_project_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'activities' => ['nullable', 'array', 'max:100'],
            'activities.*.id' => ['nullable', 'integer'],
            'activities.*.title' => ['required', 'string', 'max:255'],
            'activities.*.description' => ['nullable', 'string', 'max:5000'],
            'activities.*.activity_date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'icon' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'progress' => ['required', 'in:planned,ongoing,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'activities.*.title' => 'activity name',
            'activities.*.description' => 'activity description',
            'activities.*.activity_date' => 'activity date',
            'gallery.*' => 'gallery image',
            'website_project_category_id' => 'category',
        ];
    }
}
