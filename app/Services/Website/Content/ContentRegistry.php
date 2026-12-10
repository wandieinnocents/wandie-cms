<?php

namespace App\Services\Website\Content;

use App\Services\Website;

/**
 * Every website content module the API serves, grouped by section. Each one is
 * a ContentService in app/Services/Website/<Section>/ with its own routes in
 * routes/api.php. Used by GET /api/v1/modules, the content webhooks and the
 * platform's usage figures.
 */
class ContentRegistry
{
    public const SERVICES = [
        // Services
        Website\Services\ServiceService::class,
        Website\Services\ServiceCategoryService::class,
        // Blog
        Website\Blog\BlogService::class,
        Website\Blog\BlogCategoryService::class,
        Website\Blog\BlogSubCategoryService::class,
        // Programs
        Website\Programs\ProgramService::class,
        Website\Programs\ProgramCategoryService::class,
        // Projects
        Website\Projects\ProjectService::class,
        Website\Projects\ProjectCategoryService::class,
        // Team
        Website\Team\TeamMemberService::class,
        Website\Team\TeamMemberCategoryService::class,
        // Events
        Website\Events\EventService::class,
        Website\Events\EventCategoryService::class,
        // Gallery
        Website\Gallery\PhotoService::class,
        Website\Gallery\AlbumService::class,
        // Videos
        Website\Videos\VideoService::class,
        Website\Videos\VideoCategoryService::class,
        // Resources
        Website\Resources\ResourceService::class,
        Website\Resources\ResourceCategoryService::class,
        // Testimonials
        Website\Testimonials\TestimonialService::class,
        // Partners
        Website\Partners\PartnerService::class,
        Website\Partners\PartnerCategoryService::class,
        // Faqs
        Website\Faqs\FaqService::class,
        Website\Faqs\FaqCategoryService::class,
        // Sliders
        Website\Sliders\SliderService::class,
        Website\Sliders\SliderPlacementService::class,
        // Banners
        Website\Banners\BannerService::class,
        Website\Banners\BannerPlacementService::class,
        // Engagement
        Website\Engagement\AnnouncementService::class,
        // About
        Website\About\MilestoneService::class,
        Website\About\ObjectiveService::class,
        Website\About\GoalService::class,
        Website\About\CoreValueService::class,
        Website\About\ImpactStatisticService::class,
        Website\About\HowWeWorkService::class,
        Website\About\DepartmentService::class,
        // Contact
        Website\Contact\AreaOfOperationService::class,
        // Configuration
        Website\Configuration\SocialLinkService::class,
        // Pages
        Website\Pages\CallToActionService::class,
        Website\Pages\PageHeroService::class,
    ];

    /** @return array<string, ContentService> key => service */
    public static function all(): array
    {
        $services = [];
        foreach (self::SERVICES as $class) {
            $service = app($class);
            $services[$service->key()] = $service;
        }

        return $services;
    }

    public static function get(string $key): ?ContentService
    {
        return self::all()[$key] ?? null;
    }

    /** @return array<class-string, string> model class => key (first service wins) */
    public static function models(): array
    {
        $models = [];
        foreach (self::all() as $key => $service) {
            $models[$service->model()] ??= $key;
        }

        return $models;
    }
}
