<?php

namespace App\Services\Website\DemoContent;

/**
 * Sample programs, program categories and objectives.
 * Categories and programs are matched by slug; objectives by title. Icons are Feather names.
 */
class ProgramsContent
{
    public static function categories(): array
    {
        return [
            ['slug' => 'skills-and-training', 'name' => 'Skills & Training', 'description' => 'Building practical construction skills.'],
            ['slug' => 'community-housing', 'name' => 'Community Housing', 'description' => 'Helping families build safe, affordable homes.'],
        ];
    }

    public static function programs(): array
    {
        return [
            ['slug' => 'site-apprenticeship-program', 'title' => 'Site Apprenticeship Program', 'category' => 'skills-and-training', 'icon' => 'book-open',
                'subtitle' => 'Hands-on training for young builders',
                'summary' => 'Young people learn masonry, steel fixing and carpentry alongside our site teams.',
                'description' => '<p>Apprentices spend six months on our sites, learning practical skills from experienced foremen and earning a certificate on completion.</p>'],
            ['slug' => 'affordable-home-builder-program', 'title' => 'Affordable Home Builder Program', 'category' => 'community-housing', 'icon' => 'home',
                'subtitle' => 'Build in phases, within your budget',
                'summary' => 'Standard house plans, bills of quantities and phased building to help families build step by step.',
                'description' => '<p>Families choose a standard plan and build in stages (foundation, walling, roofing, finishing) with materials and supervision from BuildMax.</p>'],
            ['slug' => 'site-safety-program', 'title' => 'Site Safety Program', 'category' => 'skills-and-training', 'icon' => 'shield',
                'subtitle' => 'Every worker home safe',
                'summary' => 'Daily safety briefings, protective equipment and safe working practices on every site.',
                'description' => '<p>Every site has a safety lead, daily briefings and the right protective equipment for each task.</p>'],
        ];
    }

    public static function objectives(): array
    {
        return [
            ['title' => 'Deliver every project on time and within budget', 'icon' => 'clock', 'description' => 'Clear schedules, honest estimates and weekly progress reports.'],
            ['title' => 'Build skills in the communities we work in', 'icon' => 'users', 'description' => 'Train and employ local workers on our sites.'],
            ['title' => 'Keep every site safe', 'icon' => 'shield', 'description' => 'Zero lost-time injuries through training and protective equipment.'],
        ];
    }
}
