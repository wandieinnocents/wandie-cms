<?php

namespace App\Http\Requests\Cms;

use App\Models\BlogSubCategory;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Validation for blog posts (admin and content API). */
class BlogRequest extends CmsRecordRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title')))]);
    }

    protected function storeRules(): array
    {
        $id = $this->isUpdate() ? $this->recordId() : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blogs,slug'.($id ? ','.$id : '')],
            'author_id' => ['required', 'integer', 'exists:users,id'],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'blog_sub_category_id' => $this->subCategoryRules(),
            'excerpt' => ['nullable', 'string', 'max:10000'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /** A sub category must belong to the chosen category, and is required when that category has active ones. */
    private function subCategoryRules(): array
    {
        $categoryId = (int) $this->input('blog_category_id');

        return [
            Rule::requiredIf(fn () => $categoryId > 0 && BlogSubCategory::query()
                ->where('blog_category_id', $categoryId)->where('is_active', true)->exists()),
            'nullable',
            'integer',
            Rule::exists('blog_sub_categories', 'id')->where('blog_category_id', $categoryId)->whereNull('deleted_at'),
        ];
    }
}
