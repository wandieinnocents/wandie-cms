<?php

use App\Http\Controllers\BackEnd\Announcements\AnnouncementController;
use App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController;
use App\Http\Controllers\BackEnd\Background\BackgroundController;
use App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController;
use App\Http\Controllers\BackEnd\Banners\BannerController;
use App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController;
use App\Http\Controllers\BackEnd\Blogs\BlogController;
use App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController;
use App\Http\Controllers\BackEnd\CallToActions\CallToActionController;
use App\Http\Controllers\BackEnd\ContactInformation\ContactInformationController;
use App\Http\Controllers\BackEnd\ContactInquiries\ContactInquiryController;
use App\Http\Controllers\BackEnd\CoreValues\CoreValueController;
use App\Http\Controllers\BackEnd\Departments\DepartmentController;
use App\Http\Controllers\BackEnd\EventCategories\EventCategoryController;
use App\Http\Controllers\BackEnd\Events\EventController;
use App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController;
use App\Http\Controllers\BackEnd\Faqs\FaqController;
use App\Http\Controllers\BackEnd\Footer\FooterController;
use App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController;
use App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController;
use App\Http\Controllers\BackEnd\Goals\GoalController;
use App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController;
use App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController;
use App\Http\Controllers\BackEnd\Milestones\MilestoneController;
use App\Http\Controllers\BackEnd\MissionVision\MissionVisionController;
use App\Http\Controllers\BackEnd\Objectives\ObjectiveController;
use App\Http\Controllers\BackEnd\PageHeroes\PageHeroController;
use App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController;
use App\Http\Controllers\BackEnd\Partners\PartnerController;
use App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController;
use App\Http\Controllers\BackEnd\Programs\ProgramController;
use App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController;
use App\Http\Controllers\BackEnd\Resources\DownloadResourceController;
use App\Http\Controllers\BackEnd\Seo\SeoController;
use App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController;
use App\Http\Controllers\BackEnd\Services\ServiceController;
use App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController;
use App\Http\Controllers\BackEnd\Sliders\SliderController;
use App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController;
use App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController;
use App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController;
use App\Http\Controllers\BackEnd\Testimonials\TestimonialController;
use App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController;
use App\Http\Controllers\BackEnd\Videos\VideoController;
use App\Http\Controllers\BackEnd\VolunteerApplications\VolunteerApplicationController;
use App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController;
use App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController;
use App\Http\Controllers\BackEnd\WebsiteSettings\WebsiteSettingController;
use Illuminate\Support\Facades\Route;

/*
| Route::cmsModule('blogs', BlogController::class) registers the resource routes
| plus trash, restore, force-delete, toggle and duplicate
| (RouteServiceProvider::registerCmsModuleMacro).
|
| Website management modules. Loaded inside the /admin group of routes/web.php,
| so they live at /admin/..., with the cms. route name prefix.
*/

// Services
Route::cmsModule('service_categories', ServiceCategoryController::class, idParameter: true);

Route::cmsModule('services', ServiceController::class);
// Hero Section (one per website page, opened per page with ?for=<page>)
Route::get('page_heroes', [PageHeroController::class, 'index'])->name('page_heroes.index');
Route::put('page_heroes/{page}', [PageHeroController::class, 'update'])->name('page_heroes.update');

// How We Work (About Us)
Route::cmsModule('how_we_work', HowWeWorkController::class, idParameter: true);

// Call To Action (one list, opened per website page with ?for=<page>)
Route::cmsModule('call_to_actions', CallToActionController::class, idParameter: true);

// Testimonials
Route::cmsModule('testimonials', TestimonialController::class);
// Blog Categories
Route::cmsModule('blog_categories', BlogCategoryController::class);
// Blog Sub Categories
Route::cmsModule('blog_sub_categories', BlogSubCategoryController::class, idParameter: true);

// Blogs
Route::cmsModule('blogs', BlogController::class);
// Objectives
Route::cmsModule('objectives', ObjectiveController::class);
// Program Categories
Route::cmsModule('program_categories', ProgramCategoryController::class, idParameter: true);

// Programs
Route::cmsModule('programs', ProgramController::class);
// Departments
Route::cmsModule('departments', DepartmentController::class);
// Team Member Categories
Route::cmsModule('team_member_categories', TeamMemberCategoryController::class, idParameter: true);

// Team Members
Route::cmsModule('team_members', TeamMemberController::class);
// Partner Categories
Route::cmsModule('partner_categories', PartnerCategoryController::class, idParameter: true);

// Partners
Route::cmsModule('partners', PartnerController::class);
// FAQ Categories
Route::cmsModule('faq_categories', FaqCategoryController::class, idParameter: true);

// FAQs
Route::cmsModule('faqs', FaqController::class);
// Event Categories
Route::cmsModule('event_categories', EventCategoryController::class, idParameter: true);

// Events
Route::cmsModule('events', EventController::class);
// Announcements
Route::cmsModule('announcements', AnnouncementController::class);
// Resource Categories
Route::cmsModule('resource_categories', ResourceCategoryController::class);
// Resources
Route::get('resources/trash', [DownloadResourceController::class, 'trash'])->name('resources.trash');
Route::patch('resources/{id}/restore', [DownloadResourceController::class, 'restore'])->name('resources.restore');
Route::delete('resources/{id}/force-delete', [DownloadResourceController::class, 'forceDelete'])->name('resources.force-delete');
Route::patch('resources/{id}/toggle', [DownloadResourceController::class, 'toggle'])->name('resources.toggle');
Route::get('resources/{id}/download', [DownloadResourceController::class, 'download'])->name('resources.download');
Route::post('resources/{id}/duplicate', [DownloadResourceController::class, 'duplicate'])->name('resources.duplicate');
Route::resource('resources', DownloadResourceController::class);
// Goals
Route::cmsModule('goals', GoalController::class);
// Core Values
Route::cmsModule('core_values', CoreValueController::class);
// Milestones
Route::cmsModule('milestones', MilestoneController::class);
// Impact Statistics
Route::cmsModule('impact_statistics', ImpactStatisticController::class);
// Areas of Operation
Route::cmsModule('areas_of_operation', AreaOfOperationController::class);
// Social Media Links
Route::cmsModule('social_links', SocialLinkController::class);
// Banner Placements
Route::cmsModule('banner_placements', BannerPlacementController::class, idParameter: true);

// Slider Placements
Route::cmsModule('slider_placements', SliderPlacementController::class, idParameter: true);

// Sliders
Route::cmsModule('sliders', SliderController::class, idParameter: true);

// Banners
Route::cmsModule('banners', BannerController::class);
// Photo Categories
Route::cmsModule('gallery_categories', GalleryCategoryController::class);
// Gallery
Route::cmsModule('gallery', GalleryAlbumController::class);
// Video Categories
Route::cmsModule('video_categories', VideoCategoryController::class, idParameter: true);

// Videos
Route::cmsModule('videos', VideoController::class);
// Contact Inquiries
Route::get('contact_inquiries/trash', [ContactInquiryController::class, 'trash'])->name('contact_inquiries.trash');
Route::patch('contact_inquiries/{id}/restore', [ContactInquiryController::class, 'restore'])->name('contact_inquiries.restore');
Route::delete('contact_inquiries/{id}/force-delete', [ContactInquiryController::class, 'forceDelete'])->name('contact_inquiries.force-delete');
Route::resource('contact_inquiries', ContactInquiryController::class)->except(['create', 'store']);
// Volunteer Applications
Route::get('volunteer_applications/trash', [VolunteerApplicationController::class, 'trash'])->name('volunteer_applications.trash');
Route::patch('volunteer_applications/{id}/restore', [VolunteerApplicationController::class, 'restore'])->name('volunteer_applications.restore');
Route::delete('volunteer_applications/{id}/force-delete', [VolunteerApplicationController::class, 'forceDelete'])->name('volunteer_applications.force-delete');
Route::get('volunteer_applications/{id}/cv', [VolunteerApplicationController::class, 'downloadCv'])->name('volunteer_applications.cv');
Route::resource('volunteer_applications', VolunteerApplicationController::class)->except(['create', 'store']);

// Project categories (website). /admin/project_categories belongs to Project Management.
Route::get('website_project_categories/trash', [WebsiteProjectCategoryController::class, 'trash'])->name('project_categories.trash');
Route::patch('website_project_categories/{id}/restore', [WebsiteProjectCategoryController::class, 'restore'])->name('project_categories.restore');
Route::delete('website_project_categories/{id}/force-delete', [WebsiteProjectCategoryController::class, 'forceDelete'])->name('project_categories.force-delete');
Route::patch('website_project_categories/{id}/toggle', [WebsiteProjectCategoryController::class, 'toggle'])->name('project_categories.toggle');
Route::post('website_project_categories/{id}/duplicate', [WebsiteProjectCategoryController::class, 'duplicate'])->name('project_categories.duplicate');
Route::resource('website_project_categories', WebsiteProjectCategoryController::class)->names('project_categories')->parameters(['website_project_categories' => 'id']);

// Projects (website): /admin/projects belongs to Project Management
Route::get('website_projects/trash', [WebsiteProjectController::class, 'trash'])->name('projects.trash');
Route::patch('website_projects/{id}/restore', [WebsiteProjectController::class, 'restore'])->name('projects.restore');
Route::delete('website_projects/{id}/force-delete', [WebsiteProjectController::class, 'forceDelete'])->name('projects.force-delete');
Route::patch('website_projects/{id}/toggle', [WebsiteProjectController::class, 'toggle'])->name('projects.toggle');
Route::post('website_projects/{id}/duplicate', [WebsiteProjectController::class, 'duplicate'])->name('projects.duplicate');
Route::resource('website_projects', WebsiteProjectController::class)->names('projects')->parameters(['website_projects' => 'project']);

// Background (About Us)
Route::get('background', [BackgroundController::class, 'edit'])->name('background.edit');
Route::put('background', [BackgroundController::class, 'update'])->name('background.update');

// Mission & Vision
Route::get('mission_vision', [MissionVisionController::class, 'edit'])->name('mission_vision.edit');
Route::put('mission_vision', [MissionVisionController::class, 'update'])->name('mission_vision.update');

// Website Settings
Route::get('website_settings', [WebsiteSettingController::class, 'edit'])->name('website_settings.edit');
Route::put('website_settings', [WebsiteSettingController::class, 'update'])->name('website_settings.update');

// Footer Management
Route::get('footer', [FooterController::class, 'edit'])->name('footer.edit');
Route::put('footer', [FooterController::class, 'update'])->name('footer.update');

// Contact Information
Route::get('contact_information', [ContactInformationController::class, 'edit'])->name('contact_information.edit');
Route::put('contact_information', [ContactInformationController::class, 'update'])->name('contact_information.update');

// SEO Management
Route::put('seo/defaults', [SeoController::class, 'updateDefaults'])->name('seo.defaults');
Route::post('seo/{id}/duplicate', [SeoController::class, 'duplicate'])->name('seo.duplicate');
Route::get('seo/trash', [SeoController::class, 'trash'])->name('seo.trash');
Route::patch('seo/{id}/restore', [SeoController::class, 'restore'])->name('seo.restore');
Route::delete('seo/{id}/force-delete', [SeoController::class, 'forceDelete'])->name('seo.force-delete');
Route::resource('seo', SeoController::class);
