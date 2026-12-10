<?php

namespace App\Services\Website\DemoContent;

/** Sample team members and categories. Categories matched by slug; members by name. */
class TeamContent
{
    public static function categories(): array
    {
        return [
            ['slug' => 'leadership', 'name' => 'Leadership', 'description' => 'The team that runs BuildMax Contractors.'],
            ['slug' => 'technical-team', 'name' => 'Technical Team', 'description' => 'Engineers, architects and site supervisors.'],
        ];
    }

    public static function members(): array
    {
        return [
            ['name' => 'Samuel Mukasa', 'position' => 'Managing Director', 'category' => 'leadership', 'is_leadership' => true,
                'bio' => 'Leads the company and oversees every project from proposal to handover.'],
            ['name' => 'Esther Nambi', 'position' => 'Finance & Administration Manager', 'category' => 'leadership', 'is_leadership' => true,
                'bio' => 'Manages budgets, procurement and client accounts.'],
            ['name' => 'Joseph Kato', 'position' => 'Civil Engineer', 'category' => 'technical-team', 'is_leadership' => false,
                'bio' => 'Designs structures and checks quality on site.'],
            ['name' => 'Brenda Akello', 'position' => 'Architect', 'category' => 'technical-team', 'is_leadership' => false,
                'bio' => 'Prepares house plans, drawings and 3D renders with clients.'],
            ['name' => 'Ivan Tumusiime', 'position' => 'Site Supervisor', 'category' => 'technical-team', 'is_leadership' => false,
                'bio' => 'Runs day-to-day work on site and keeps clients updated.'],
        ];
    }
}
