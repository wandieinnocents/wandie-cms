<?php

/*
| Tenant plans and their limits (roadmap phase 4.1).
|
| A tenant's plan is the `plan` column on the central tenants table. A tenant with
| no plan (e.g. imported legacy sites) gets `default`.
|
| Limits: null means unlimited.
|   users           tenant users (admin accounts)
|   storage_mb      uploaded files (public/uploads/tenants/<id> plus storage/tenant<id>)
|   custom_domains  domains besides the free <id>.<base domain> subdomain
|   api_write       may the content API create/update/delete records
|   modules         '*' or a list: website module keys (config/website_modules.php)
|                   and/or core module ids (10 Products, 19 Stock, 77 Orders, 78 Quotations,
|                   6 Residences, 8 Logs). Dashboard, Users, Roles, Permissions and
|                   Settings are always available.
*/

$websiteBasics = [
    'services', 'page_heroes', 'call_to_actions', 'how_we_work', 'testimonials', 'blogs', 'programs',
    'projects', 'team_members', 'partners', 'faqs', 'events', 'announcements', 'resources',
    'background', 'mission_vision', 'goals', 'core_values', 'objectives', 'milestones', 'impact_statistics',
    'departments', 'areas_of_operation', 'website_settings', 'contact_information', 'social_links', 'seo',
    'footer', 'banners', 'sliders', 'gallery', 'videos', 'contact_inquiries', 'volunteer_applications',
];

return [
    'default' => env('TENANT_DEFAULT_PLAN', 'unlimited'),

    // Plan given to sites created through self-service sign-up.
    'signup_plan' => env('SIGNUP_PLAN', 'starter'),

    'plans' => [
        'starter' => [
            'label' => 'Starter',
            'users' => 3,
            'storage_mb' => 500,
            'custom_domains' => 0,
            'api_write' => false,
            'modules' => $websiteBasics,
        ],
        'business' => [
            'label' => 'Business',
            'users' => 15,
            'storage_mb' => 5120,
            'custom_domains' => 2,
            'api_write' => true,
            'modules' => array_merge($websiteBasics, [10, 19, 77, 78]),
        ],
        'unlimited' => [
            'label' => 'Unlimited',
            'users' => null,
            'storage_mb' => null,
            'custom_domains' => null,
            'api_write' => true,
            'modules' => '*',
        ],
    ],
];
