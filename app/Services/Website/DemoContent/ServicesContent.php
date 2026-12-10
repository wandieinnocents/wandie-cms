<?php

namespace App\Services\Website\DemoContent;

/**
 * Services page content: its hero, and the services the website lists.
 * Services are matched by slug. Icons are Feather names.
 */
class ServicesContent
{
    public static function hero(): array
    {
        return ['page' => 'services', 'title' => 'Our Services', 'subtitle' => 'Design, build, renovate and manage: everything your project needs from one trusted team.'];
    }

    /** Service categories. The website does not group its services, so none are defined. */
    public static function categories(): array
    {
        return [];
    }

    public static function services(): array
    {
        return [
            ['slug' => 'residential-construction', 'title' => 'Residential Construction', 'icon' => 'home',
                'summary' => 'High-quality homes, from single-family houses to multi-unit developments, with attention to detail and superior craftsmanship.',
                'points' => ['Custom homes & bungalows', 'Apartments & housing complexes', 'Storeyed residences']],
            ['slug' => 'commercial-construction', 'title' => 'Commercial Construction', 'icon' => 'briefcase',
                'summary' => 'Office buildings, retail spaces and hospitality establishments that are functional and aesthetically pleasing.',
                'points' => ['Office buildings', 'Retail spaces', 'Hospitality projects']],
            ['slug' => 'industrial-construction', 'title' => 'Industrial Construction', 'icon' => 'settings',
                'summary' => 'Large-scale industrial projects, including factories, warehouses and distribution centres, built for durability and efficiency.',
                'points' => ['Factories & warehouses', 'Distribution centres', 'Infrastructure works']],
            ['slug' => 'renovations-and-remodeling', 'title' => 'Renovations & Remodeling', 'icon' => 'tool',
                'summary' => 'Transforming existing structures through renovation and remodeling, enhancing both functionality and appearance.',
                'points' => ['Upgrades & refurbishment', 'Extensions & alterations', 'Structural repairs']],
            ['slug' => 'project-management', 'title' => 'Project Management', 'icon' => 'clock',
                'summary' => 'End-to-end project management that delivers projects on time and within budget while maintaining the highest quality standards.',
                'points' => ['Scheduling & resourcing', 'On-site supervision', 'Quality control & reporting']],
            ['slug' => 'design-and-build', 'title' => 'Design and Build', 'icon' => 'pen-tool',
                'summary' => 'An integrated service combining architectural design, engineering and construction into a single streamlined process.',
                'points' => ['Architectural design', 'Engineering & BOQs', 'Single point of responsibility']],
            ['slug' => 'consultation-and-advisory', 'title' => 'Consultation and Advisory', 'icon' => 'message-circle',
                'summary' => 'Expert guidance through the planning, design and construction phases to help clients achieve their vision.',
                'points' => ['Feasibility studies', 'Cost estimates', 'Technical advice']],
        ];
    }
}
