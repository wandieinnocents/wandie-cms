<?php

namespace App\Http\Requests\Cms;

use App\Rules\WebAddress;

/** Validation for TeamMember records (admin and content API). Generated from the admin controller's rules. */
class TeamMemberRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'team_member_category_id' => ['required', 'integer', 'exists:team_member_categories,id,deleted_at,NULL'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'staff_position_id' => ['nullable', 'integer', 'exists:staff_positions,id'],
            'bio' => ['nullable', 'string', 'max:10000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', new WebAddress, 'max:2048'],
            'is_leadership' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
