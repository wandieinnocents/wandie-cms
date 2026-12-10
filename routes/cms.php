<?php

use Illuminate\Support\Facades\Route;

/*
| Website management modules. Loaded inside the /admin group of routes/web.php,
| so they live at /admin/..., with the cms. route name prefix.
*/

// Services
Route::get('service_categories/trash', [\App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController::class, 'trash'])->name('service_categories.trash');
Route::patch('service_categories/{id}/restore', [\App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController::class, 'restore'])->name('service_categories.restore');
Route::delete('service_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController::class, 'forceDelete'])->name('service_categories.force-delete');
Route::patch('service_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController::class, 'toggle'])->name('service_categories.toggle');
Route::post('service_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController::class, 'duplicate'])->name('service_categories.duplicate');
Route::resource('service_categories', \App\Http\Controllers\BackEnd\ServiceCategories\ServiceCategoryController::class)->parameters(['service_categories' => 'id']);

Route::get('services/trash', [\App\Http\Controllers\BackEnd\Services\ServiceController::class, 'trash'])->name('services.trash');
Route::patch('services/{id}/restore', [\App\Http\Controllers\BackEnd\Services\ServiceController::class, 'restore'])->name('services.restore');
Route::delete('services/{id}/force-delete', [\App\Http\Controllers\BackEnd\Services\ServiceController::class, 'forceDelete'])->name('services.force-delete');
Route::patch('services/{id}/toggle', [\App\Http\Controllers\BackEnd\Services\ServiceController::class, 'toggle'])->name('services.toggle');
Route::post('services/{id}/duplicate', [\App\Http\Controllers\BackEnd\Services\ServiceController::class, 'duplicate'])->name('services.duplicate');
Route::resource('services', \App\Http\Controllers\BackEnd\Services\ServiceController::class);
// Hero Section (one per website page, opened per page with ?for=<page>)
Route::get('page_heroes', [\App\Http\Controllers\BackEnd\PageHeroes\PageHeroController::class, 'index'])->name('page_heroes.index');
Route::put('page_heroes/{page}', [\App\Http\Controllers\BackEnd\PageHeroes\PageHeroController::class, 'update'])->name('page_heroes.update');

// How We Work (About Us)
Route::get('how_we_work/trash', [\App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController::class, 'trash'])->name('how_we_work.trash');
Route::patch('how_we_work/{id}/restore', [\App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController::class, 'restore'])->name('how_we_work.restore');
Route::delete('how_we_work/{id}/force-delete', [\App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController::class, 'forceDelete'])->name('how_we_work.force-delete');
Route::patch('how_we_work/{id}/toggle', [\App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController::class, 'toggle'])->name('how_we_work.toggle');
Route::post('how_we_work/{id}/duplicate', [\App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController::class, 'duplicate'])->name('how_we_work.duplicate');
Route::resource('how_we_work', \App\Http\Controllers\BackEnd\HowWeWork\HowWeWorkController::class)->parameters(['how_we_work' => 'id']);

// Call To Action (one list, opened per website page with ?for=<page>)
Route::get('call_to_actions/trash', [\App\Http\Controllers\BackEnd\CallToActions\CallToActionController::class, 'trash'])->name('call_to_actions.trash');
Route::patch('call_to_actions/{id}/restore', [\App\Http\Controllers\BackEnd\CallToActions\CallToActionController::class, 'restore'])->name('call_to_actions.restore');
Route::delete('call_to_actions/{id}/force-delete', [\App\Http\Controllers\BackEnd\CallToActions\CallToActionController::class, 'forceDelete'])->name('call_to_actions.force-delete');
Route::patch('call_to_actions/{id}/toggle', [\App\Http\Controllers\BackEnd\CallToActions\CallToActionController::class, 'toggle'])->name('call_to_actions.toggle');
Route::post('call_to_actions/{id}/duplicate', [\App\Http\Controllers\BackEnd\CallToActions\CallToActionController::class, 'duplicate'])->name('call_to_actions.duplicate');
Route::resource('call_to_actions', \App\Http\Controllers\BackEnd\CallToActions\CallToActionController::class)->parameters(['call_to_actions' => 'id']);

// Testimonials
Route::get('testimonials/trash', [\App\Http\Controllers\BackEnd\Testimonials\TestimonialController::class, 'trash'])->name('testimonials.trash');
Route::patch('testimonials/{id}/restore', [\App\Http\Controllers\BackEnd\Testimonials\TestimonialController::class, 'restore'])->name('testimonials.restore');
Route::delete('testimonials/{id}/force-delete', [\App\Http\Controllers\BackEnd\Testimonials\TestimonialController::class, 'forceDelete'])->name('testimonials.force-delete');
Route::patch('testimonials/{id}/toggle', [\App\Http\Controllers\BackEnd\Testimonials\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
Route::post('testimonials/{id}/duplicate', [\App\Http\Controllers\BackEnd\Testimonials\TestimonialController::class, 'duplicate'])->name('testimonials.duplicate');
Route::resource('testimonials', \App\Http\Controllers\BackEnd\Testimonials\TestimonialController::class);
// Blog Categories
Route::get('blog_categories/trash', [\App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController::class, 'trash'])->name('blog_categories.trash');
Route::patch('blog_categories/{id}/restore', [\App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController::class, 'restore'])->name('blog_categories.restore');
Route::delete('blog_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController::class, 'forceDelete'])->name('blog_categories.force-delete');
Route::patch('blog_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController::class, 'toggle'])->name('blog_categories.toggle');
Route::post('blog_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController::class, 'duplicate'])->name('blog_categories.duplicate');
Route::resource('blog_categories', \App\Http\Controllers\BackEnd\BlogCategories\BlogCategoryController::class);
// Blog Sub Categories
Route::get('blog_sub_categories/trash', [\App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController::class, 'trash'])->name('blog_sub_categories.trash');
Route::patch('blog_sub_categories/{id}/restore', [\App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController::class, 'restore'])->name('blog_sub_categories.restore');
Route::delete('blog_sub_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController::class, 'forceDelete'])->name('blog_sub_categories.force-delete');
Route::patch('blog_sub_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController::class, 'toggle'])->name('blog_sub_categories.toggle');
Route::post('blog_sub_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController::class, 'duplicate'])->name('blog_sub_categories.duplicate');
Route::resource('blog_sub_categories', \App\Http\Controllers\BackEnd\BlogSubCategories\BlogSubCategoryController::class)->parameters(['blog_sub_categories' => 'id']);

// Blogs
Route::get('blogs/trash', [\App\Http\Controllers\BackEnd\Blogs\BlogController::class, 'trash'])->name('blogs.trash');
Route::patch('blogs/{id}/restore', [\App\Http\Controllers\BackEnd\Blogs\BlogController::class, 'restore'])->name('blogs.restore');
Route::delete('blogs/{id}/force-delete', [\App\Http\Controllers\BackEnd\Blogs\BlogController::class, 'forceDelete'])->name('blogs.force-delete');
Route::patch('blogs/{id}/toggle', [\App\Http\Controllers\BackEnd\Blogs\BlogController::class, 'toggle'])->name('blogs.toggle');
Route::post('blogs/{id}/duplicate', [\App\Http\Controllers\BackEnd\Blogs\BlogController::class, 'duplicate'])->name('blogs.duplicate');
Route::resource('blogs', \App\Http\Controllers\BackEnd\Blogs\BlogController::class);
// Objectives
Route::get('objectives/trash', [\App\Http\Controllers\BackEnd\Objectives\ObjectiveController::class, 'trash'])->name('objectives.trash');
Route::patch('objectives/{id}/restore', [\App\Http\Controllers\BackEnd\Objectives\ObjectiveController::class, 'restore'])->name('objectives.restore');
Route::delete('objectives/{id}/force-delete', [\App\Http\Controllers\BackEnd\Objectives\ObjectiveController::class, 'forceDelete'])->name('objectives.force-delete');
Route::patch('objectives/{id}/toggle', [\App\Http\Controllers\BackEnd\Objectives\ObjectiveController::class, 'toggle'])->name('objectives.toggle');
Route::post('objectives/{id}/duplicate', [\App\Http\Controllers\BackEnd\Objectives\ObjectiveController::class, 'duplicate'])->name('objectives.duplicate');
Route::resource('objectives', \App\Http\Controllers\BackEnd\Objectives\ObjectiveController::class);
// Program Categories
Route::get('program_categories/trash', [\App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController::class, 'trash'])->name('program_categories.trash');
Route::patch('program_categories/{id}/restore', [\App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController::class, 'restore'])->name('program_categories.restore');
Route::delete('program_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController::class, 'forceDelete'])->name('program_categories.force-delete');
Route::patch('program_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController::class, 'toggle'])->name('program_categories.toggle');
Route::post('program_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController::class, 'duplicate'])->name('program_categories.duplicate');
Route::resource('program_categories', \App\Http\Controllers\BackEnd\ProgramCategories\ProgramCategoryController::class)->parameters(['program_categories' => 'id']);

// Programs
Route::get('programs/trash', [\App\Http\Controllers\BackEnd\Programs\ProgramController::class, 'trash'])->name('programs.trash');
Route::patch('programs/{id}/restore', [\App\Http\Controllers\BackEnd\Programs\ProgramController::class, 'restore'])->name('programs.restore');
Route::delete('programs/{id}/force-delete', [\App\Http\Controllers\BackEnd\Programs\ProgramController::class, 'forceDelete'])->name('programs.force-delete');
Route::patch('programs/{id}/toggle', [\App\Http\Controllers\BackEnd\Programs\ProgramController::class, 'toggle'])->name('programs.toggle');
Route::post('programs/{id}/duplicate', [\App\Http\Controllers\BackEnd\Programs\ProgramController::class, 'duplicate'])->name('programs.duplicate');
Route::resource('programs', \App\Http\Controllers\BackEnd\Programs\ProgramController::class);
// Departments
Route::get('departments/trash', [\App\Http\Controllers\BackEnd\Departments\DepartmentController::class, 'trash'])->name('departments.trash');
Route::patch('departments/{id}/restore', [\App\Http\Controllers\BackEnd\Departments\DepartmentController::class, 'restore'])->name('departments.restore');
Route::delete('departments/{id}/force-delete', [\App\Http\Controllers\BackEnd\Departments\DepartmentController::class, 'forceDelete'])->name('departments.force-delete');
Route::patch('departments/{id}/toggle', [\App\Http\Controllers\BackEnd\Departments\DepartmentController::class, 'toggle'])->name('departments.toggle');
Route::post('departments/{id}/duplicate', [\App\Http\Controllers\BackEnd\Departments\DepartmentController::class, 'duplicate'])->name('departments.duplicate');
Route::resource('departments', \App\Http\Controllers\BackEnd\Departments\DepartmentController::class);
// Team Member Categories
Route::get('team_member_categories/trash', [\App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController::class, 'trash'])->name('team_member_categories.trash');
Route::patch('team_member_categories/{id}/restore', [\App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController::class, 'restore'])->name('team_member_categories.restore');
Route::delete('team_member_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController::class, 'forceDelete'])->name('team_member_categories.force-delete');
Route::patch('team_member_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController::class, 'toggle'])->name('team_member_categories.toggle');
Route::post('team_member_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController::class, 'duplicate'])->name('team_member_categories.duplicate');
Route::resource('team_member_categories', \App\Http\Controllers\BackEnd\TeamMemberCategories\TeamMemberCategoryController::class)->parameters(['team_member_categories' => 'id']);

// Team Members
Route::get('team_members/trash', [\App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController::class, 'trash'])->name('team_members.trash');
Route::patch('team_members/{id}/restore', [\App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController::class, 'restore'])->name('team_members.restore');
Route::delete('team_members/{id}/force-delete', [\App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController::class, 'forceDelete'])->name('team_members.force-delete');
Route::patch('team_members/{id}/toggle', [\App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController::class, 'toggle'])->name('team_members.toggle');
Route::post('team_members/{id}/duplicate', [\App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController::class, 'duplicate'])->name('team_members.duplicate');
Route::resource('team_members', \App\Http\Controllers\BackEnd\TeamMembers\TeamMemberController::class);
// Partner Categories
Route::get('partner_categories/trash', [\App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController::class, 'trash'])->name('partner_categories.trash');
Route::patch('partner_categories/{id}/restore', [\App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController::class, 'restore'])->name('partner_categories.restore');
Route::delete('partner_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController::class, 'forceDelete'])->name('partner_categories.force-delete');
Route::patch('partner_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController::class, 'toggle'])->name('partner_categories.toggle');
Route::post('partner_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController::class, 'duplicate'])->name('partner_categories.duplicate');
Route::resource('partner_categories', \App\Http\Controllers\BackEnd\PartnerCategories\PartnerCategoryController::class)->parameters(['partner_categories' => 'id']);

// Partners
Route::get('partners/trash', [\App\Http\Controllers\BackEnd\Partners\PartnerController::class, 'trash'])->name('partners.trash');
Route::patch('partners/{id}/restore', [\App\Http\Controllers\BackEnd\Partners\PartnerController::class, 'restore'])->name('partners.restore');
Route::delete('partners/{id}/force-delete', [\App\Http\Controllers\BackEnd\Partners\PartnerController::class, 'forceDelete'])->name('partners.force-delete');
Route::patch('partners/{id}/toggle', [\App\Http\Controllers\BackEnd\Partners\PartnerController::class, 'toggle'])->name('partners.toggle');
Route::post('partners/{id}/duplicate', [\App\Http\Controllers\BackEnd\Partners\PartnerController::class, 'duplicate'])->name('partners.duplicate');
Route::resource('partners', \App\Http\Controllers\BackEnd\Partners\PartnerController::class);
// FAQ Categories
Route::get('faq_categories/trash', [\App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController::class, 'trash'])->name('faq_categories.trash');
Route::patch('faq_categories/{id}/restore', [\App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController::class, 'restore'])->name('faq_categories.restore');
Route::delete('faq_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController::class, 'forceDelete'])->name('faq_categories.force-delete');
Route::patch('faq_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController::class, 'toggle'])->name('faq_categories.toggle');
Route::post('faq_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController::class, 'duplicate'])->name('faq_categories.duplicate');
Route::resource('faq_categories', \App\Http\Controllers\BackEnd\FaqCategories\FaqCategoryController::class)->parameters(['faq_categories' => 'id']);

// FAQs
Route::get('faqs/trash', [\App\Http\Controllers\BackEnd\Faqs\FaqController::class, 'trash'])->name('faqs.trash');
Route::patch('faqs/{id}/restore', [\App\Http\Controllers\BackEnd\Faqs\FaqController::class, 'restore'])->name('faqs.restore');
Route::delete('faqs/{id}/force-delete', [\App\Http\Controllers\BackEnd\Faqs\FaqController::class, 'forceDelete'])->name('faqs.force-delete');
Route::patch('faqs/{id}/toggle', [\App\Http\Controllers\BackEnd\Faqs\FaqController::class, 'toggle'])->name('faqs.toggle');
Route::post('faqs/{id}/duplicate', [\App\Http\Controllers\BackEnd\Faqs\FaqController::class, 'duplicate'])->name('faqs.duplicate');
Route::resource('faqs', \App\Http\Controllers\BackEnd\Faqs\FaqController::class);
// Event Categories
Route::get('event_categories/trash', [\App\Http\Controllers\BackEnd\EventCategories\EventCategoryController::class, 'trash'])->name('event_categories.trash');
Route::patch('event_categories/{id}/restore', [\App\Http\Controllers\BackEnd\EventCategories\EventCategoryController::class, 'restore'])->name('event_categories.restore');
Route::delete('event_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\EventCategories\EventCategoryController::class, 'forceDelete'])->name('event_categories.force-delete');
Route::patch('event_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\EventCategories\EventCategoryController::class, 'toggle'])->name('event_categories.toggle');
Route::post('event_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\EventCategories\EventCategoryController::class, 'duplicate'])->name('event_categories.duplicate');
Route::resource('event_categories', \App\Http\Controllers\BackEnd\EventCategories\EventCategoryController::class)->parameters(['event_categories' => 'id']);

// Events
Route::get('events/trash', [\App\Http\Controllers\BackEnd\Events\EventController::class, 'trash'])->name('events.trash');
Route::patch('events/{id}/restore', [\App\Http\Controllers\BackEnd\Events\EventController::class, 'restore'])->name('events.restore');
Route::delete('events/{id}/force-delete', [\App\Http\Controllers\BackEnd\Events\EventController::class, 'forceDelete'])->name('events.force-delete');
Route::patch('events/{id}/toggle', [\App\Http\Controllers\BackEnd\Events\EventController::class, 'toggle'])->name('events.toggle');
Route::post('events/{id}/duplicate', [\App\Http\Controllers\BackEnd\Events\EventController::class, 'duplicate'])->name('events.duplicate');
Route::resource('events', \App\Http\Controllers\BackEnd\Events\EventController::class);
// Announcements
Route::get('announcements/trash', [\App\Http\Controllers\BackEnd\Announcements\AnnouncementController::class, 'trash'])->name('announcements.trash');
Route::patch('announcements/{id}/restore', [\App\Http\Controllers\BackEnd\Announcements\AnnouncementController::class, 'restore'])->name('announcements.restore');
Route::delete('announcements/{id}/force-delete', [\App\Http\Controllers\BackEnd\Announcements\AnnouncementController::class, 'forceDelete'])->name('announcements.force-delete');
Route::patch('announcements/{id}/toggle', [\App\Http\Controllers\BackEnd\Announcements\AnnouncementController::class, 'toggle'])->name('announcements.toggle');
Route::post('announcements/{id}/duplicate', [\App\Http\Controllers\BackEnd\Announcements\AnnouncementController::class, 'duplicate'])->name('announcements.duplicate');
Route::resource('announcements', \App\Http\Controllers\BackEnd\Announcements\AnnouncementController::class);
// Resource Categories
Route::get('resource_categories/trash', [\App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController::class, 'trash'])->name('resource_categories.trash');
Route::patch('resource_categories/{id}/restore', [\App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController::class, 'restore'])->name('resource_categories.restore');
Route::delete('resource_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController::class, 'forceDelete'])->name('resource_categories.force-delete');
Route::patch('resource_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController::class, 'toggle'])->name('resource_categories.toggle');
Route::post('resource_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController::class, 'duplicate'])->name('resource_categories.duplicate');
Route::resource('resource_categories', \App\Http\Controllers\BackEnd\ResourceCategories\ResourceCategoryController::class);
// Resources
Route::get('resources/trash', [\App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class, 'trash'])->name('resources.trash');
Route::patch('resources/{id}/restore', [\App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class, 'restore'])->name('resources.restore');
Route::delete('resources/{id}/force-delete', [\App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class, 'forceDelete'])->name('resources.force-delete');
Route::patch('resources/{id}/toggle', [\App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class, 'toggle'])->name('resources.toggle');
Route::get('resources/{id}/download', [\App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class, 'download'])->name('resources.download');
Route::post('resources/{id}/duplicate',[\App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class, 'duplicate'])->name('resources.duplicate');
Route::resource('resources', \App\Http\Controllers\BackEnd\Resources\DownloadResourceController::class);
// Goals
Route::get('goals/trash', [\App\Http\Controllers\BackEnd\Goals\GoalController::class, 'trash'])->name('goals.trash');
Route::patch('goals/{id}/restore', [\App\Http\Controllers\BackEnd\Goals\GoalController::class, 'restore'])->name('goals.restore');
Route::delete('goals/{id}/force-delete', [\App\Http\Controllers\BackEnd\Goals\GoalController::class, 'forceDelete'])->name('goals.force-delete');
Route::patch('goals/{id}/toggle', [\App\Http\Controllers\BackEnd\Goals\GoalController::class, 'toggle'])->name('goals.toggle');
Route::post('goals/{id}/duplicate', [\App\Http\Controllers\BackEnd\Goals\GoalController::class, 'duplicate'])->name('goals.duplicate');
Route::resource('goals', \App\Http\Controllers\BackEnd\Goals\GoalController::class);
// Core Values
Route::get('core_values/trash', [\App\Http\Controllers\BackEnd\CoreValues\CoreValueController::class, 'trash'])->name('core_values.trash');
Route::patch('core_values/{id}/restore', [\App\Http\Controllers\BackEnd\CoreValues\CoreValueController::class, 'restore'])->name('core_values.restore');
Route::delete('core_values/{id}/force-delete', [\App\Http\Controllers\BackEnd\CoreValues\CoreValueController::class, 'forceDelete'])->name('core_values.force-delete');
Route::patch('core_values/{id}/toggle', [\App\Http\Controllers\BackEnd\CoreValues\CoreValueController::class, 'toggle'])->name('core_values.toggle');
Route::post('core_values/{id}/duplicate', [\App\Http\Controllers\BackEnd\CoreValues\CoreValueController::class, 'duplicate'])->name('core_values.duplicate');
Route::resource('core_values', \App\Http\Controllers\BackEnd\CoreValues\CoreValueController::class);
// Milestones
Route::get('milestones/trash', [\App\Http\Controllers\BackEnd\Milestones\MilestoneController::class, 'trash'])->name('milestones.trash');
Route::patch('milestones/{id}/restore', [\App\Http\Controllers\BackEnd\Milestones\MilestoneController::class, 'restore'])->name('milestones.restore');
Route::delete('milestones/{id}/force-delete', [\App\Http\Controllers\BackEnd\Milestones\MilestoneController::class, 'forceDelete'])->name('milestones.force-delete');
Route::patch('milestones/{id}/toggle', [\App\Http\Controllers\BackEnd\Milestones\MilestoneController::class, 'toggle'])->name('milestones.toggle');
Route::post('milestones/{id}/duplicate', [\App\Http\Controllers\BackEnd\Milestones\MilestoneController::class, 'duplicate'])->name('milestones.duplicate');
Route::resource('milestones', \App\Http\Controllers\BackEnd\Milestones\MilestoneController::class);
// Impact Statistics
Route::get('impact_statistics/trash', [\App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController::class, 'trash'])->name('impact_statistics.trash');
Route::patch('impact_statistics/{id}/restore', [\App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController::class, 'restore'])->name('impact_statistics.restore');
Route::delete('impact_statistics/{id}/force-delete', [\App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController::class, 'forceDelete'])->name('impact_statistics.force-delete');
Route::patch('impact_statistics/{id}/toggle', [\App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController::class, 'toggle'])->name('impact_statistics.toggle');
Route::post('impact_statistics/{id}/duplicate', [\App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController::class, 'duplicate'])->name('impact_statistics.duplicate');
Route::resource('impact_statistics', \App\Http\Controllers\BackEnd\ImpactStatistics\ImpactStatisticController::class);
// Areas of Operation
Route::get('areas_of_operation/trash', [\App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController::class, 'trash'])->name('areas_of_operation.trash');
Route::patch('areas_of_operation/{id}/restore', [\App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController::class, 'restore'])->name('areas_of_operation.restore');
Route::delete('areas_of_operation/{id}/force-delete', [\App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController::class, 'forceDelete'])->name('areas_of_operation.force-delete');
Route::patch('areas_of_operation/{id}/toggle', [\App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController::class, 'toggle'])->name('areas_of_operation.toggle');
Route::post('areas_of_operation/{id}/duplicate', [\App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController::class, 'duplicate'])->name('areas_of_operation.duplicate');
Route::resource('areas_of_operation', \App\Http\Controllers\BackEnd\AreasOfOperation\AreaOfOperationController::class);
// Social Media Links
Route::get('social_links/trash', [\App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController::class, 'trash'])->name('social_links.trash');
Route::patch('social_links/{id}/restore', [\App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController::class, 'restore'])->name('social_links.restore');
Route::delete('social_links/{id}/force-delete', [\App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController::class, 'forceDelete'])->name('social_links.force-delete');
Route::patch('social_links/{id}/toggle', [\App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController::class, 'toggle'])->name('social_links.toggle');
Route::post('social_links/{id}/duplicate', [\App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController::class, 'duplicate'])->name('social_links.duplicate');
Route::resource('social_links', \App\Http\Controllers\BackEnd\SocialLinks\SocialLinkController::class);
// Banner Placements
Route::get('banner_placements/trash', [\App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController::class, 'trash'])->name('banner_placements.trash');
Route::patch('banner_placements/{id}/restore', [\App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController::class, 'restore'])->name('banner_placements.restore');
Route::delete('banner_placements/{id}/force-delete', [\App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController::class, 'forceDelete'])->name('banner_placements.force-delete');
Route::patch('banner_placements/{id}/toggle', [\App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController::class, 'toggle'])->name('banner_placements.toggle');
Route::post('banner_placements/{id}/duplicate', [\App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController::class, 'duplicate'])->name('banner_placements.duplicate');
Route::resource('banner_placements', \App\Http\Controllers\BackEnd\BannerPlacements\BannerPlacementController::class)->parameters(['banner_placements' => 'id']);

// Slider Placements
Route::get('slider_placements/trash', [\App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController::class, 'trash'])->name('slider_placements.trash');
Route::patch('slider_placements/{id}/restore', [\App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController::class, 'restore'])->name('slider_placements.restore');
Route::delete('slider_placements/{id}/force-delete', [\App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController::class, 'forceDelete'])->name('slider_placements.force-delete');
Route::patch('slider_placements/{id}/toggle', [\App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController::class, 'toggle'])->name('slider_placements.toggle');
Route::post('slider_placements/{id}/duplicate', [\App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController::class, 'duplicate'])->name('slider_placements.duplicate');
Route::resource('slider_placements', \App\Http\Controllers\BackEnd\SliderPlacements\SliderPlacementController::class)->parameters(['slider_placements' => 'id']);

// Sliders
Route::get('sliders/trash', [\App\Http\Controllers\BackEnd\Sliders\SliderController::class, 'trash'])->name('sliders.trash');
Route::patch('sliders/{id}/restore', [\App\Http\Controllers\BackEnd\Sliders\SliderController::class, 'restore'])->name('sliders.restore');
Route::delete('sliders/{id}/force-delete', [\App\Http\Controllers\BackEnd\Sliders\SliderController::class, 'forceDelete'])->name('sliders.force-delete');
Route::patch('sliders/{id}/toggle', [\App\Http\Controllers\BackEnd\Sliders\SliderController::class, 'toggle'])->name('sliders.toggle');
Route::post('sliders/{id}/duplicate', [\App\Http\Controllers\BackEnd\Sliders\SliderController::class, 'duplicate'])->name('sliders.duplicate');
Route::resource('sliders', \App\Http\Controllers\BackEnd\Sliders\SliderController::class)->parameters(['sliders' => 'id']);

// Banners
Route::get('banners/trash', [\App\Http\Controllers\BackEnd\Banners\BannerController::class, 'trash'])->name('banners.trash');
Route::patch('banners/{id}/restore', [\App\Http\Controllers\BackEnd\Banners\BannerController::class, 'restore'])->name('banners.restore');
Route::delete('banners/{id}/force-delete', [\App\Http\Controllers\BackEnd\Banners\BannerController::class, 'forceDelete'])->name('banners.force-delete');
Route::patch('banners/{id}/toggle', [\App\Http\Controllers\BackEnd\Banners\BannerController::class, 'toggle'])->name('banners.toggle');
Route::post('banners/{id}/duplicate', [\App\Http\Controllers\BackEnd\Banners\BannerController::class, 'duplicate'])->name('banners.duplicate');
Route::resource('banners', \App\Http\Controllers\BackEnd\Banners\BannerController::class);
// Photo Categories
Route::get('gallery_categories/trash', [\App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController::class, 'trash'])->name('gallery_categories.trash');
Route::patch('gallery_categories/{id}/restore', [\App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController::class, 'restore'])->name('gallery_categories.restore');
Route::delete('gallery_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController::class, 'forceDelete'])->name('gallery_categories.force-delete');
Route::patch('gallery_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController::class, 'toggle'])->name('gallery_categories.toggle');
Route::post('gallery_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController::class, 'duplicate'])->name('gallery_categories.duplicate');
Route::resource('gallery_categories', \App\Http\Controllers\BackEnd\GalleryCategories\GalleryCategoryController::class);
// Gallery
Route::get('gallery/trash', [\App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController::class, 'trash'])->name('gallery.trash');
Route::patch('gallery/{id}/restore', [\App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController::class, 'restore'])->name('gallery.restore');
Route::delete('gallery/{id}/force-delete', [\App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController::class, 'forceDelete'])->name('gallery.force-delete');
Route::patch('gallery/{id}/toggle', [\App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController::class, 'toggle'])->name('gallery.toggle');
Route::post('gallery/{id}/duplicate', [\App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController::class, 'duplicate'])->name('gallery.duplicate');
Route::resource('gallery', \App\Http\Controllers\BackEnd\Gallery\GalleryAlbumController::class);
// Video Categories
Route::get('video_categories/trash', [\App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController::class, 'trash'])->name('video_categories.trash');
Route::patch('video_categories/{id}/restore', [\App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController::class, 'restore'])->name('video_categories.restore');
Route::delete('video_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController::class, 'forceDelete'])->name('video_categories.force-delete');
Route::patch('video_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController::class, 'toggle'])->name('video_categories.toggle');
Route::post('video_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController::class, 'duplicate'])->name('video_categories.duplicate');
Route::resource('video_categories', \App\Http\Controllers\BackEnd\VideoCategories\VideoCategoryController::class)->parameters(['video_categories' => 'id']);

// Videos
Route::get('videos/trash', [\App\Http\Controllers\BackEnd\Videos\VideoController::class, 'trash'])->name('videos.trash');
Route::patch('videos/{id}/restore', [\App\Http\Controllers\BackEnd\Videos\VideoController::class, 'restore'])->name('videos.restore');
Route::delete('videos/{id}/force-delete', [\App\Http\Controllers\BackEnd\Videos\VideoController::class, 'forceDelete'])->name('videos.force-delete');
Route::patch('videos/{id}/toggle', [\App\Http\Controllers\BackEnd\Videos\VideoController::class, 'toggle'])->name('videos.toggle');
Route::post('videos/{id}/duplicate', [\App\Http\Controllers\BackEnd\Videos\VideoController::class, 'duplicate'])->name('videos.duplicate');
Route::resource('videos', \App\Http\Controllers\BackEnd\Videos\VideoController::class);
// Contact Inquiries
Route::get('contact_inquiries/trash', [\App\Http\Controllers\BackEnd\ContactInquiries\ContactInquiryController::class, 'trash'])->name('contact_inquiries.trash');
Route::patch('contact_inquiries/{id}/restore', [\App\Http\Controllers\BackEnd\ContactInquiries\ContactInquiryController::class, 'restore'])->name('contact_inquiries.restore');
Route::delete('contact_inquiries/{id}/force-delete', [\App\Http\Controllers\BackEnd\ContactInquiries\ContactInquiryController::class, 'forceDelete'])->name('contact_inquiries.force-delete');
Route::resource('contact_inquiries', \App\Http\Controllers\BackEnd\ContactInquiries\ContactInquiryController::class)->except(['create', 'store']);
// Volunteer Applications
Route::get('volunteer_applications/trash', [\App\Http\Controllers\BackEnd\VolunteerApplications\VolunteerApplicationController::class, 'trash'])->name('volunteer_applications.trash');
Route::patch('volunteer_applications/{id}/restore', [\App\Http\Controllers\BackEnd\VolunteerApplications\VolunteerApplicationController::class, 'restore'])->name('volunteer_applications.restore');
Route::delete('volunteer_applications/{id}/force-delete', [\App\Http\Controllers\BackEnd\VolunteerApplications\VolunteerApplicationController::class, 'forceDelete'])->name('volunteer_applications.force-delete');
Route::get('volunteer_applications/{id}/cv', [\App\Http\Controllers\BackEnd\VolunteerApplications\VolunteerApplicationController::class, 'downloadCv'])->name('volunteer_applications.cv');
Route::resource('volunteer_applications', \App\Http\Controllers\BackEnd\VolunteerApplications\VolunteerApplicationController::class)->except(['create', 'store']);

// Project categories (website). /admin/project_categories belongs to Project Management.
Route::get('website_project_categories/trash', [\App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController::class, 'trash'])->name('project_categories.trash');
Route::patch('website_project_categories/{id}/restore', [\App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController::class, 'restore'])->name('project_categories.restore');
Route::delete('website_project_categories/{id}/force-delete', [\App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController::class, 'forceDelete'])->name('project_categories.force-delete');
Route::patch('website_project_categories/{id}/toggle', [\App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController::class, 'toggle'])->name('project_categories.toggle');
Route::post('website_project_categories/{id}/duplicate', [\App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController::class, 'duplicate'])->name('project_categories.duplicate');
Route::resource('website_project_categories', \App\Http\Controllers\BackEnd\WebsiteProjectCategories\WebsiteProjectCategoryController::class)->names('project_categories')->parameters(['website_project_categories' => 'id']);

// Projects (website): /admin/projects belongs to Project Management
Route::get('website_projects/trash', [\App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController::class, 'trash'])->name('projects.trash');
Route::patch('website_projects/{id}/restore', [\App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController::class, 'restore'])->name('projects.restore');
Route::delete('website_projects/{id}/force-delete', [\App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController::class, 'forceDelete'])->name('projects.force-delete');
Route::patch('website_projects/{id}/toggle', [\App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController::class, 'toggle'])->name('projects.toggle');
Route::post('website_projects/{id}/duplicate', [\App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController::class, 'duplicate'])->name('projects.duplicate');
Route::resource('website_projects', \App\Http\Controllers\BackEnd\WebsiteProjects\WebsiteProjectController::class)->names('projects')->parameters(['website_projects' => 'project']);

// Background (About Us)
Route::get('background', [\App\Http\Controllers\BackEnd\Background\BackgroundController::class, 'edit'])->name('background.edit');
Route::put('background', [\App\Http\Controllers\BackEnd\Background\BackgroundController::class, 'update'])->name('background.update');

// Mission & Vision
Route::get('mission_vision', [\App\Http\Controllers\BackEnd\MissionVision\MissionVisionController::class, 'edit'])->name('mission_vision.edit');
Route::put('mission_vision', [\App\Http\Controllers\BackEnd\MissionVision\MissionVisionController::class, 'update'])->name('mission_vision.update');

// Website Settings
Route::get('website_settings', [\App\Http\Controllers\BackEnd\WebsiteSettings\WebsiteSettingController::class, 'edit'])->name('website_settings.edit');
Route::put('website_settings', [\App\Http\Controllers\BackEnd\WebsiteSettings\WebsiteSettingController::class, 'update'])->name('website_settings.update');

// Footer Management
Route::get('footer', [\App\Http\Controllers\BackEnd\Footer\FooterController::class, 'edit'])->name('footer.edit');
Route::put('footer', [\App\Http\Controllers\BackEnd\Footer\FooterController::class, 'update'])->name('footer.update');

// Contact Information
Route::get('contact_information', [\App\Http\Controllers\BackEnd\ContactInformation\ContactInformationController::class, 'edit'])->name('contact_information.edit');
Route::put('contact_information', [\App\Http\Controllers\BackEnd\ContactInformation\ContactInformationController::class, 'update'])->name('contact_information.update');

// SEO Management
Route::put('seo/defaults', [\App\Http\Controllers\BackEnd\Seo\SeoController::class, 'updateDefaults'])->name('seo.defaults');
Route::post('seo/{id}/duplicate', [\App\Http\Controllers\BackEnd\Seo\SeoController::class, 'duplicate'])->name('seo.duplicate');
Route::get('seo/trash',[\App\Http\Controllers\BackEnd\Seo\SeoController::class, 'trash'])->name('seo.trash');
Route::patch('seo/{id}/restore', [\App\Http\Controllers\BackEnd\Seo\SeoController::class, 'restore'])->name('seo.restore');
Route::delete('seo/{id}/force-delete', [\App\Http\Controllers\BackEnd\Seo\SeoController::class, 'forceDelete'])->name('seo.force-delete');
Route::resource('seo', \App\Http\Controllers\BackEnd\Seo\SeoController::class);

