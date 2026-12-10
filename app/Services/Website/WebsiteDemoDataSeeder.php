<?php

namespace App\Services\Website;

use App\Models\Announcement;
use App\Models\AreaOfOperation;
use App\Models\Department;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\GalleryAlbum;
use App\Models\GalleryCategory;
use App\Models\ImpactStatistic;
use App\Models\Milestone;
use App\Models\Partner;
use App\Models\PartnerCategory;
use App\Models\ResourceCategory;
use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\WebsiteProject;
use App\Models\WebsiteProjectCategory;
use App\Models\BannerPlacement;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSubCategory;
use App\Models\Brand;
use App\Models\CallToAction;
use App\Models\CoreValue;
use App\Models\DiscountCategory;
use App\Models\Goal;
use App\Models\HowWeWorkStep;
use App\Models\Objective;
use App\Models\PageHero;
use App\Models\ParentProductCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\GeneralSetting;
use App\Models\PaymentMethod;
use App\Models\Slider;
use App\Models\SliderPlacement;
use App\Models\SocialLink;
use App\Models\Supplier;
use App\Models\TeamMember;
use App\Models\TeamMemberCategory;
use App\Models\Testimonial;
use App\Models\Unit;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\Website\DemoContent\AboutContent;
use App\Services\Website\DemoContent\BlogContent;
use App\Services\Website\DemoContent\EngagementContent;
use App\Services\Website\DemoContent\MediaContent;
use App\Services\Website\DemoContent\OrganizationContent;
use App\Services\Website\DemoContent\HomepageContent;
use App\Services\Website\DemoContent\ProductsContent;
use App\Services\Website\DemoContent\ProgramsContent;
use App\Services\Website\DemoContent\ServicesContent;
use App\Services\Website\DemoContent\SiteContent;
use App\Services\Website\DemoContent\TeamContent;
use App\Services\Website\DemoContent\TestimonialsContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Supplies and keeps in sync the website's starting content, using the application's own
 * models and tables. The content itself lives in App\Services\Website\DemoContent\*.
 *
 * Safe to run repeatedly (php artisan website:seed-demo):
 *  - each definition is matched to its record by a stable key (slug, name, page, settings key,
 *    or seed_key on tables without a natural unique field) and created or updated;
 *  - records an administrator added (no matching key) are never touched or deleted;
 *  - a demo record an administrator moved to trash is left in the trash;
 *  - an image is only set when the record has none or its file is missing, so uploads are kept;
 *  - "missing only" mode creates missing records and leaves existing ones as they are.
 *
 * To reuse in another project: edit the DemoContent classes, and point the seed methods
 * below at that project's models.
 */
class WebsiteDemoDataSeeder
{
    private bool $missingOnly = false;

    private ?int $userId = null;

    /** Counts for the module being seeded. */
    private array $stats = [];

    /** Columns per table, read once. */
    private array $columns = [];

    /** module key => [label, method] in the order they run */
    public function modules(): array
    {
        return [
            'homepage' => ['Homepage (Hero Section and Call To Action)', 'seedHomepage'],
            'about' => ['About Us', 'seedAbout'],
            'organization' => ['Departments, milestones, impact statistics, areas', 'seedOrganization'],
            'services' => ['Services', 'seedServices'],
            'testimonials' => ['Testimonials', 'seedTestimonials'],
            'blogs' => ['Blog categories, sub categories and posts', 'seedBlogs'],
            'programs' => ['Programs', 'seedPrograms'],
            'objectives' => ['Objectives', 'seedObjectives'],
            'team' => ['Team members', 'seedTeam'],
            'partners' => ['Partners', 'seedPartners'],
            'faqs' => ['FAQs', 'seedFaqs'],
            'events' => ['Events', 'seedEvents'],
            'announcements' => ['Announcements', 'seedAnnouncements'],
            'resources' => ['Resource categories', 'seedResources'],
            'gallery' => ['Photo gallery', 'seedGallery'],
            'projects' => ['Projects', 'seedProjects'],
            'videos' => ['Videos', 'seedVideos'],
            'products' => ['Products', 'seedProducts'],
            'sliders' => ['Sliders (homepage hero slideshow, placement Home Hero)', 'seedSliders'],
            'payments' => ['Payment methods (Cash, Bank Transfer) and bank information', 'seedPayments'],
            'branding' => ['Logo, footer logo and favicon (Website Settings)', 'seedBranding'],
            'contact' => ['Contact details and social links (header and footer)', 'seedContact'],
            'site' => ['Site-wide (Projects and Contact heroes, placements, footer)', 'seedSite'],
        ];
    }

    /** Create missing records only; leave existing ones unchanged. */
    public function onlyMissing(bool $onlyMissing = true): static
    {
        $this->missingOnly = $onlyMissing;

        return $this;
    }

    /**
     * Seeds every module (or the given ones). $progress is called after each module with
     * (key, label, stats). Returns stats per module.
     */
    public function run(?array $only = null, ?callable $progress = null): array
    {
        $results = [];
        foreach ($this->modules() as $key => [$label]) {
            if ($only !== null && ! in_array($key, $only, true)) {
                continue;
            }
            $results[$key] = $this->seedModule($key);
            if ($progress) {
                $progress($key, $label, $results[$key]);
            }
        }

        return $results;
    }

    /** Seeds one module inside a transaction and returns its counts. */
    public function seedModule(string $key): array
    {
        $method = $this->modules()[$key][1] ?? null;
        if (! $method) {
            throw new \InvalidArgumentException("Unknown website content module [$key].");
        }

        $this->userId ??= User::query()->orderBy('id')->value('id');
        $this->stats = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'skipped' => 0];
        DB::transaction(fn () => $this->{$method}());

        return $this->stats;
    }

    /* =====================================================================
       Modules
       ===================================================================== */

    /** Homepage: only the Hero Section and the Call To Action. */
    public function seedHomepage(): void
    {
        $this->seedHeroSection();
        $this->seedCallToAction();
    }

    public function seedHeroSection(): void
    {
        $this->syncHero(HomepageContent::hero());
    }

    public function seedCallToAction(): void
    {
        $this->syncCallToAction(HomepageContent::callToAction());
    }

    public function seedAbout(): void
    {
        $this->syncHero(AboutContent::hero());
        $this->syncSettings('background', AboutContent::background());
        $this->syncSettings('mission_vision', AboutContent::missionVision());

        foreach (array_values(AboutContent::goals()) as $i => $goal) {
            $this->sync(Goal::class, ['title' => $goal['title']], [
                'description' => $goal['description'] ?? null, 'icon' => $goal['icon'] ?? null, 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        foreach (array_values(AboutContent::coreValues()) as $i => $value) {
            $this->syncBySeedKey(CoreValue::class, $value['key'], ['title' => $value['title']], [
                'title' => $value['title'], 'description' => $value['description'], 'icon' => $value['icon'], 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        foreach (array_values(AboutContent::howWeWork()) as $i => $step) {
            $this->syncBySeedKey(HowWeWorkStep::class, $step['key'], ['title' => $step['title']], [
                'title' => $step['title'], 'subtitle' => $step['subtitle'], 'icon' => $step['icon'], 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        $this->syncCallToAction(AboutContent::callToAction());
    }

    public function seedServices(): void
    {
        $this->syncHero(ServicesContent::hero());

        foreach (array_values(ServicesContent::categories()) as $i => $category) {
            $this->sync(ServiceCategory::class, ['slug' => $category['slug']], [
                'name' => $category['name'], 'description' => $category['description'] ?? null, 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        foreach (array_values(ServicesContent::services()) as $i => $service) {
            $values = [
                'title' => $service['title'],
                'icon' => $service['icon'],
                'summary' => $service['summary'],
                'description' => $this->listHtml($service['points'] ?? []),
                'is_active' => true,
                'sort_order' => $i,
            ];
            // A category is only set when the content names one; an administrator's choice is kept otherwise.
            if (! empty($service['category'])) {
                $values['service_category_id'] = ServiceCategory::where('slug', $service['category'])->value('id');
            }
            $this->sync(Service::class, ['slug' => $service['slug']], $values);
        }
    }

    public function seedTestimonials(): void
    {
        foreach (array_values(TestimonialsContent::testimonials()) as $i => $t) {
            $record = $this->sync(Testimonial::class, ['author_name' => $t['author_name'], 'organization' => $t['organization'] ?? null], [
                'author_title' => $t['author_title'] ?? null, 'quote' => $t['quote'], 'rating' => $t['rating'] ?? 5, 'is_featured' => (bool) ($t['is_featured'] ?? false),
                'is_active' => true, 'sort_order' => $i,
            ]);
            $this->syncImage($record, 'photo', $t['photo'] ?? null, 'website/testimonials');
        }
    }

    public function seedBlogs(): void
    {
        foreach (array_values(BlogContent::categories()) as $i => $c) {
            $this->sync(BlogCategory::class, ['slug' => $c['slug']], ['name' => $c['name'], 'description' => $c['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(BlogContent::subCategories()) as $i => $c) {
            $this->sync(BlogSubCategory::class, ['slug' => $c['slug']], [
                'name' => $c['name'], 'blog_category_id' => BlogCategory::where('slug', $c['category'])->value('id'),
                'description' => $c['description'] ?? null, 'is_active' => true, 'sort_order' => $i,
            ]);
        }
        foreach (array_values(BlogContent::posts()) as $i => $post) {
            $record = $this->sync(Blog::class, ['slug' => $post['slug']], [
                'title' => $post['title'],
                'author_id' => $this->userId,
                'blog_category_id' => BlogCategory::where('slug', $post['category'])->value('id'),
                'blog_sub_category_id' => ! empty($post['sub_category']) ? BlogSubCategory::where('slug', $post['sub_category'])->value('id') : null,
                'excerpt' => $post['excerpt'] ?? null,
                'content' => $post['content'],
                'status' => 'published',
                'is_featured' => (bool) ($post['is_featured'] ?? false),
                'published_at' => $post['published_at'] ?? now()->toDateString(),
                'is_active' => true,
                'sort_order' => $i,
            ]);
            $this->syncImage($record, 'featured_image', $post['image'] ?? null, 'website/blogs');
        }
    }

    public function seedPrograms(): void
    {
        foreach (array_values(ProgramsContent::categories()) as $i => $c) {
            $this->sync(ProgramCategory::class, ['slug' => $c['slug']], ['name' => $c['name'], 'description' => $c['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(ProgramsContent::programs()) as $i => $program) {
            $this->sync(Program::class, ['slug' => $program['slug']], [
                'title' => $program['title'],
                'program_category_id' => ! empty($program['category']) ? ProgramCategory::where('slug', $program['category'])->value('id') : null,
                'subtitle' => $program['subtitle'] ?? null,
                'summary' => $program['summary'] ?? null,
                'description' => $program['description'] ?? null,
                'icon' => $program['icon'] ?? null,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }
    }

    public function seedObjectives(): void
    {
        foreach (array_values(ProgramsContent::objectives()) as $i => $objective) {
            $this->sync(Objective::class, ['title' => $objective['title']], [
                'description' => $objective['description'] ?? null, 'icon' => $objective['icon'] ?? null, 'is_active' => true, 'sort_order' => $i,
            ]);
        }
    }

    public function seedTeam(): void
    {
        foreach (array_values(TeamContent::categories()) as $i => $c) {
            $this->sync(TeamMemberCategory::class, ['slug' => $c['slug']], ['name' => $c['name'], 'description' => $c['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(TeamContent::members()) as $i => $m) {
            $record = $this->sync(TeamMember::class, ['name' => $m['name']], [
                'position' => $m['position'],
                'team_member_category_id' => ! empty($m['category']) ? TeamMemberCategory::where('slug', $m['category'])->value('id') : null,
                'bio' => $m['bio'] ?? null,
                'email' => $m['email'] ?? null,
                'phone' => $m['phone'] ?? null,
                'is_leadership' => (bool) ($m['is_leadership'] ?? false),
                'is_active' => true,
                'sort_order' => $i,
            ]);
            $this->syncImage($record, 'photo', $m['photo'] ?? null, 'website/team_members');
        }
    }

    public function seedOrganization(): void
    {
        foreach (array_values(OrganizationContent::departments()) as $i => $d) {
            $this->sync(Department::class, ['slug' => $d['slug']], ['name' => $d['name'], 'description' => $d['description'] ?? null, 'icon' => $d['icon'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(OrganizationContent::milestones()) as $i => $m) {
            $this->sync(Milestone::class, ['title' => $m['title']], ['year' => $m['year'], 'description' => $m['description'] ?? null, 'icon' => $m['icon'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(OrganizationContent::impactStatistics()) as $i => $s) {
            $this->sync(ImpactStatistic::class, ['label' => $s['label']], ['value' => $s['value'], 'suffix' => $s['suffix'] ?? null, 'icon' => $s['icon'] ?? null, 'description' => $s['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(OrganizationContent::areasOfOperation()) as $i => $a) {
            $this->sync(AreaOfOperation::class, ['name' => $a['name']], ['description' => $a['description'] ?? null, 'icon' => $a['icon'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
    }

    public function seedPartners(): void
    {
        $this->syncCategories(PartnerCategory::class, EngagementContent::partnerCategories());
        foreach (array_values(EngagementContent::partners()) as $i => $p) {
            $record = $this->sync(Partner::class, ['name' => $p['name']], [
                'partner_category_id' => PartnerCategory::where('slug', $p['category'])->value('id'),
                'partner_type' => $p['partner_type'] ?? null, 'website_url' => $p['website_url'] ?? null,
                'description' => $p['description'] ?? null, 'is_active' => true, 'sort_order' => $i,
            ]);
            $this->syncImage($record, 'logo', $p['logo'] ?? null, 'website/partners');
        }
    }

    public function seedFaqs(): void
    {
        $this->syncCategories(FaqCategory::class, EngagementContent::faqCategories());
        foreach (array_values(EngagementContent::faqs()) as $i => $f) {
            $this->sync(Faq::class, ['question' => $f['question']], [
                'faq_category_id' => FaqCategory::where('slug', $f['category'])->value('id'),
                'answer' => $f['answer'], 'is_active' => true, 'sort_order' => $i,
            ]);
        }
    }

    public function seedEvents(): void
    {
        $this->syncCategories(EventCategory::class, EngagementContent::eventCategories());
        foreach (array_values(EngagementContent::events()) as $i => $e) {
            $record = $this->sync(Event::class, ['slug' => $e['slug']], [
                'title' => $e['title'], 'event_category_id' => EventCategory::where('slug', $e['category'])->value('id'),
                'summary' => $e['summary'] ?? null, 'description' => $e['description'] ?? null, 'venue' => $e['venue'] ?? null,
                'start_at' => $e['start_at'], 'end_at' => $e['end_at'] ?? null, 'is_active' => true, 'sort_order' => $i,
            ]);
            $this->syncImage($record, 'image', $e['image'] ?? null, 'website/events');
        }
    }

    public function seedAnnouncements(): void
    {
        foreach (array_values(EngagementContent::announcements()) as $i => $a) {
            $this->sync(Announcement::class, ['title' => $a['title']], [
                'content' => $a['content'], 'is_pinned' => (bool) ($a['is_pinned'] ?? false), 'is_active' => true, 'sort_order' => $i,
            ], ['publish_at' => now()]);
        }
    }

    public function seedResources(): void
    {
        $this->syncCategories(ResourceCategory::class, EngagementContent::resourceCategories());
    }

    /** Albums (gallery categories) and one Photos item per photo, matched by the caption's slug. */
    public function seedGallery(): void
    {
        $this->syncCategories(GalleryCategory::class, MediaContent::galleryCategories());
        foreach (array_values(MediaContent::galleryAlbums()) as $i => $album) {
            $categoryId = GalleryCategory::where('slug', $album['category'])->value('id');
            foreach (array_values($album['photos']) as $p => [$file, $caption]) {
                $record = $this->sync(GalleryAlbum::class, ['slug' => \Illuminate\Support\Str::slug($caption)], [
                    'title' => $caption, 'gallery_category_id' => $categoryId, 'is_active' => true, 'sort_order' => ($i * 100) + $p,
                ]);
                $this->syncImage($record, 'cover_image', 'assets/frontend_assets/img/gallery/'.$file, 'website/gallery');
            }
        }
    }

    public function seedProjects(): void
    {
        $this->syncCategories(WebsiteProjectCategory::class, MediaContent::projectCategories());
        foreach (array_values(MediaContent::projects()) as $i => $p) {
            $record = $this->sync(WebsiteProject::class, ['slug' => $p['slug']], [
                'title' => $p['title'], 'website_project_category_id' => WebsiteProjectCategory::where('slug', $p['category'])->value('id'),
                'summary' => $p['summary'] ?? null, 'description' => $p['description'] ?? null, 'location' => $p['location'] ?? null,
                'progress' => $p['progress'] ?? null, 'icon' => $p['icon'] ?? null, 'is_featured' => (bool) ($p['is_featured'] ?? false),
                'is_active' => true, 'sort_order' => $i,
            ]);
            $this->syncImage($record, 'image', $p['image'] ?? null, 'website/projects');
            $this->syncProjectPhotos($record, $p['photos'] ?? []);
        }
    }

    /** Gallery photos for a website project, added only when the project has none yet. */
    private function syncProjectPhotos(?WebsiteProject $project, array $files): void
    {
        if (! $project || ! $files || $project->images()->exists()) {
            $this->stats['unchanged'] += $files ? 1 : 0;
            return;
        }
        foreach (array_values($files) as $i => $file) {
            $url = $this->copyToUploads('assets/frontend_assets/img/gallery/'.$file, 'website/projects');
            if ($url) {
                $project->images()->create(['file' => $url, 'sort_order' => $i, 'created_by' => $this->userId]);
                $this->stats['created']++;
            }
        }
    }

    public function seedVideos(): void
    {
        $this->syncCategories(VideoCategory::class, MediaContent::videoCategories());
        foreach (array_values(MediaContent::videos()) as $i => $v) {
            $record = $this->sync(Video::class, ['title' => $v['title']], [
                'video_category_id' => VideoCategory::where('slug', $v['category'])->value('id'),
                'description' => $v['description'] ?? null, 'video_url' => $v['video_url'],
                'is_featured' => (bool) ($v['is_featured'] ?? false), 'is_active' => true, 'sort_order' => $i,
            ]);
            $this->syncImage($record, 'thumbnail', $v['thumbnail'] ?? null, 'website/videos');
        }
    }

    /** Category tables that share the name / slug / description / active / order shape. */
    private function syncCategories(string $modelClass, array $categories): void
    {
        foreach (array_values($categories) as $i => $c) {
            $this->sync($modelClass, ['slug' => $c['slug']], ['name' => $c['name'], 'description' => $c['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
    }

    /** Products, through the existing Products backend tables and models. */
    public function seedProducts(): void
    {
        $brands = [];
        foreach (ProductsContent::brands() as $name => $description) {
            $brand = $this->sync(Brand::class, ['brand_name' => $name], ['brand_description' => $description, 'brand_status' => 1]);
            $this->stampCode($brand, 'brand_code', 'BRD-');
            $brands[$name] = $brand?->id;
        }

        $units = [];
        foreach (ProductsContent::units() as $name) {
            $units[$name] = $this->sync(Unit::class, ['unit_name' => $name], ['unit_status' => 1])?->id;
        }

        $suppliers = [];
        foreach (ProductsContent::suppliers() as $name) {
            $supplier = $this->sync(Supplier::class, ['supplier_name' => $name], ['supplier_status' => 1]);
            $this->stampCode($supplier, 'supplier_code', 'SPL-');
            $suppliers[$name] = $supplier?->id;
        }

        $parents = [];
        $categories = [];
        foreach (ProductsContent::categories() as $parentName => $categoryNames) {
            $parent = $this->sync(ParentProductCategory::class, ['parent_product_category_name' => $parentName], ['parent_product_category_status' => 1]);
            $this->stampCode($parent, 'parent_product_category_code', 'PPC-');
            $parents[$parentName] = $parent?->id;

            foreach ($categoryNames as $categoryName) {
                $category = $this->sync(ProductCategory::class, ['product_category_name' => $categoryName], [
                    'parent_product_category_id' => $parent?->id, 'product_category_status' => 1,
                ]);
                $this->stampCode($category, 'product_category_code', 'PC-');
                $categories[$categoryName] = [$category?->id, $parent?->id];
            }
        }

        foreach (array_values(ProductsContent::discountCategories()) as $i => $c) {
            $this->sync(DiscountCategory::class, ['slug' => $c['slug']], ['name' => $c['name'], 'description' => $c['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }

        foreach (ProductsContent::products() as $item) {
            [$categoryId, $parentId] = $categories[$item['category']] ?? [null, null];
            $discount = $item['discount'] ?? null;

            $product = $this->syncBySeedKey(Product::class, $item['key'], ['product_name' => $item['name']], [
                'product_name' => $item['name'],
                'product_type' => 'product',
                'supplier_id' => $suppliers[$item['supplier']] ?? null,
                'brand_id' => $brands[$item['brand']] ?? null,
                'parent_product_category_id' => $parentId,
                'product_category_id' => $categoryId,
                'unit_id' => $units[$item['unit']] ?? null,
                'product_stock_quantity' => $item['stock'],
                'product_stock_alert' => $item['alert'],
                'product_cost_price' => $item['cost'],
                'product_selling_price' => $item['price'],
                'discount_category_id' => $discount ? DiscountCategory::where('slug', $discount['category'])->value('id') : null,
                'discount_type' => $discount['type'] ?? null,
                'discount_value' => $discount['value'] ?? null,
                'product_status' => $item['status'],
                'product_description' => $item['description'],
            ], ['product_created_date' => now()->toDateString()]);

            if ($product) {
                $this->stampCode($product, 'product_code', 'PRD-');
                $this->syncProductImage($product, $item['image'] ?? null, $item['image_source'] ?? null);
            }
        }
    }

    /** Projects and Contact heroes, banner and slider placements. */
    /** The homepage hero slideshow: sliders in the "Home Hero" placement (created if missing). */
    public function seedSliders(): void
    {
        $placement = collect(SiteContent::sliderPlacements())->firstWhere('slug', 'home-hero');
        $homeHero = $this->sync(SliderPlacement::class, ['slug' => 'home-hero'], ['name' => $placement['name'], 'description' => $placement['description'] ?? null, 'is_active' => true]);
        if (! $homeHero) {
            return;
        }
        foreach (array_values(SiteContent::homeSlides()) as $i => $slide) {
            $record = $this->sync(Slider::class, ['slider_placement_id' => $homeHero->id, 'title' => $slide['title']], [
                'subtitle' => $slide['subtitle'], 'is_active' => true, 'sort_order' => $i,
            ]);
            $this->syncImage($record, 'image', $slide['image'], 'website/sliders');
        }
    }

    /** Payment Methods with their slugs, and the bank account(s) for bank transfers. */
    public function seedPayments(): void
    {
        foreach (SiteContent::paymentMethods() as $method) {
            $record = $this->query(PaymentMethod::class)->where('slug', $method['slug'])->first()
                ?? $this->query(PaymentMethod::class)->whereNull('slug')->whereRaw('LOWER(name) = ?', [strtolower($method['name'])])->first();
            if ($record && ! $record->slug) {
                $record->forceFill(['slug' => $method['slug']])->save();
                $this->stats['updated']++;
            }
            // The name and status are left as the admin set them once the method exists.
            $this->apply(PaymentMethod::class, $record, ['slug' => $method['slug']] + ($record ? [] : ['name' => $method['name'], 'status' => 1]), []);
        }

        $settings = GeneralSetting::first();
        $values = $settings && $settings->settings ? (json_decode($settings->settings, true) ?: []) : [];
        if (GeneralSetting::cleanBankAccounts($values['bank_accounts'] ?? []) === []) {
            $values['bank_accounts'] = SiteContent::bankAccounts();
            $settings ??= new GeneralSetting();
            $settings->forceFill(['settings' => json_encode($values), 'updated_by' => $this->userId] + ($settings->exists ? [] : ['created_by' => $this->userId]))->save();
            $this->stats['created']++;
        } else {
            $this->stats['unchanged']++;
        }
    }

    /** The BuildMax logo (header and footer versions) and favicon in Website Settings, only where none is set. */
    public function seedBranding(): void
    {
        $general = WebsiteSetting::group('general');
        foreach (SiteContent::branding() as $key => $source) {
            if (! empty($general[$key]) && $this->publicFileExists($general[$key])) {
                $this->stats['unchanged']++;
                continue;
            }
            $url = $this->copyToUploads($source, 'website/website_settings');
            if ($url) {
                WebsiteSetting::query()->updateOrCreate(['group' => 'general', 'key' => $key], ['value' => $url, 'updated_by' => $this->userId]);
                $this->stats['created']++;
            }
        }
        app(\App\Services\Website\WebsiteSettingsService::class)->forget();
        forget_company_profile();
    }

    public function seedSite(): void
    {
        foreach (SiteContent::heroes() as $hero) {
            $this->syncHero($hero);
        }
        foreach (array_values(SiteContent::bannerPlacements()) as $i => $p) {
            $this->sync(BannerPlacement::class, ['slug' => $p['slug']], ['name' => $p['name'], 'description' => $p['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (array_values(SiteContent::sliderPlacements()) as $i => $p) {
            $this->sync(SliderPlacement::class, ['slug' => $p['slug']], ['name' => $p['name'], 'description' => $p['description'] ?? null, 'is_active' => true, 'sort_order' => $i]);
        }

        $this->syncSettings('footer', SiteContent::footer());
        app(\App\Services\Website\WebsiteSettingsService::class)->forget();
    }

    /**
     * Phone, email, address (Website Settings), office hours and WhatsApp (Contact Information),
     * and the social links: what the website's top bar, footer and contact page show.
     * Only empty values and missing links are filled in; nothing already set is changed.
     */
    public function seedContact(): void
    {
        $this->syncSettings('general', SiteContent::companyDetails(), true);
        $this->syncSettings('contact', SiteContent::contactInformation(), true);

        foreach (array_values(SiteContent::socialLinks()) as $i => $link) {
            $existing = $this->query(SocialLink::class)->where('platform', $link['platform'])->first();
            if ($existing) {
                $this->stats['unchanged']++;
                continue;
            }
            $this->apply(SocialLink::class, null, $link + ['is_active' => true, 'sort_order' => $i], []);
        }
        app(\App\Services\Website\WebsiteSettingsService::class)->forget();
        forget_company_profile();
    }

    /* =====================================================================
       Sync helpers
       ===================================================================== */

    private function syncHero(array $hero): void
    {
        $values = ['title' => $hero['title'], 'subtitle' => $hero['subtitle'] ?? null, 'is_active' => true];
        foreach (['description', 'highlight_words'] as $field) {
            if (array_key_exists($field, $hero)) {
                $values[$field] = $hero[$field];
            }
        }
        foreach ([1, 2] as $n) {
            if (isset($hero['button'.$n])) {
                $values['button'.$n.'_text'] = $hero['button'.$n]['text'] ?? null;
                $values['button'.$n.'_url'] = $hero['button'.$n]['url'] ?? null;
            }
        }

        $record = $this->sync(PageHero::class, ['page' => $hero['page']], $values);
        $this->syncImage($record, 'image', $hero['image'] ?? null, 'website/page_heroes');
    }

    private function syncCallToAction(array $cta): void
    {
        $values = [
            'page' => $cta['page'],
            'title' => $cta['title'],
            'subtitle' => $cta['subtitle'] ?? null,
            'description' => $cta['description'] ?? null,
            'is_active' => true,
            'sort_order' => $cta['sort_order'] ?? 0,
        ];
        foreach ([1, 2] as $n) {
            $button = $cta['button'.$n] ?? [];
            $values['button'.$n.'_text'] = $button['text'] ?? null;
            $values['button'.$n.'_url'] = $button['url'] ?? null;
            $values['button'.$n.'_icon'] = $button['icon'] ?? null;
        }

        $record = $this->syncBySeedKey(CallToAction::class, $cta['key'], ['page' => $cta['page'], 'title' => $cta['title']], $values);
        $this->syncImage($record, 'background_image', $cta['image'] ?? null, 'website/call_to_actions');
    }

    /** Website settings (key/value per group). */
    /** $fillEmptyOnly: only set values that are missing or blank, never change what is there. */
    private function syncSettings(string $group, array $values, bool $fillEmptyOnly = false): void
    {
        foreach ($values as $key => $value) {
            $row = WebsiteSetting::query()->where('group', $group)->where('key', $key)->first();
            if (! $row) {
                WebsiteSetting::query()->forceCreate(['group' => $group, 'key' => $key, 'value' => $value, 'updated_by' => $this->userId]);
                $this->stats['created']++;
            } elseif ($this->missingOnly || (string) $row->value === (string) $value || ($fillEmptyOnly && trim((string) $row->value) !== '')) {
                $this->stats['unchanged']++;
            } else {
                $row->forceFill(['value' => $value, 'updated_by' => $this->userId])->save();
                $this->stats['updated']++;
            }
        }
    }

    /**
     * Records on tables without a natural unique field: matched by seed_key. A record created
     * before seed keys existed is adopted when it matches $fallbackMatch and has no seed key yet.
     */
    private function syncBySeedKey(string $modelClass, string $seedKey, array $fallbackMatch, array $values, array $onCreate = []): ?Model
    {
        $query = $this->query($modelClass);
        $record = (clone $query)->where('seed_key', $seedKey)->first();
        if (! $record) {
            $record = (clone $query)->where($fallbackMatch)->whereNull('seed_key')->first();
            if ($record && ! $this->skipTrashed($record)) {
                $record->forceFill(['seed_key' => $seedKey])->saveQuietly();
            }
        }

        return $this->apply($modelClass, $record, $values + ['seed_key' => $seedKey], $onCreate);
    }

    /** Records with a natural unique field (slug, name, page): matched on $match. */
    private function sync(string $modelClass, array $match, array $values, array $onCreate = []): ?Model
    {
        $record = $this->query($modelClass)->where($match)->first();

        return $this->apply($modelClass, $record, $match + $values, $onCreate);
    }

    private function apply(string $modelClass, ?Model $record, array $values, array $onCreate): ?Model
    {
        if ($record && $this->skipTrashed($record)) {
            $this->stats['skipped']++;

            return null;
        }

        $table = (new $modelClass)->getTable();

        if (! $record) {
            $record = new $modelClass();
            $record->forceFill($this->onlyColumns($table, $values + $onCreate + [
                'created_by' => $this->userId, 'updated_by' => $this->userId,
            ]));
            $record->save();
            $this->stats['created']++;

            return $record;
        }

        if ($this->missingOnly) {
            $this->stats['unchanged']++;

            return $record;
        }

        $record->forceFill($this->onlyColumns($table, $values));
        // Decimal columns come back as "2021.00": the same number is not a change.
        foreach ($record->getDirty() as $key => $value) {
            $original = $record->getOriginal($key);
            if (is_numeric($value) && is_numeric($original) && (float) $value == (float) $original) {
                $record->syncOriginalAttribute($key);
            }
        }
        if ($record->isDirty()) {
            if ($this->hasColumn($table, 'updated_by')) {
                $record->updated_by = $this->userId;
            }
            $record->save();
            $this->stats['updated']++;
        } else {
            $this->stats['unchanged']++;
        }

        return $record;
    }

    /** Sets an image only when the record has none, or its file is gone. Uploads are kept. */
    private function syncImage(?Model $record, string $field, ?string $source, string $folder): void
    {
        if (! $record || ! $source) {
            return;
        }
        if ($record->{$field} && $this->publicFileExists($record->{$field})) {
            return;
        }
        $url = $this->copyToUploads($source, $folder);
        if ($url) {
            $record->forceFill([$field => $url])->saveQuietly();
        }
    }

    /** Product photos are stored as JSON strings by the Products backend. */
    private function syncProductImage(Product $product, ?string $filename, ?string $source): void
    {
        if (! $filename) {
            return;
        }
        $current = $product->product_image ? json_decode($product->product_image, true) : null;
        if (is_string($current) && $current !== '' && $this->publicFileExists($current)) {
            return;
        }
        $url = $this->copyToUploads($source ?: '', 'product_images', $filename);
        if ($url) {
            $product->forceFill(['product_image' => json_encode($url)])->saveQuietly();
        }
    }

    /** Copies a file under public/ into public/uploads/<folder> (once) and returns its URL. */
    private function copyToUploads(string $source, string $folder, ?string $filename = null): ?string
    {
        $filename ??= 'seed-'.Str::slug(pathinfo($source, PATHINFO_FILENAME)).'.'.pathinfo($source, PATHINFO_EXTENSION);
        $target = public_path(public_upload_path($folder).$filename);

        if (! is_file($target)) {
            $from = public_path(ltrim($source, '/'));
            if (! $source || ! is_file($from)) {
                return null;
            }
            copy($from, $target);
        }

        return public_upload_url($folder, $filename);
    }

    private function publicFileExists(string $url): bool
    {
        $path = ltrim((string) parse_url($url, PHP_URL_PATH), '/');

        return $path !== '' && is_file(public_path($path));
    }

    /** CODE-<id> numbering used by the admin (BRD-1, PRD-12, ...), set once. */
    private function stampCode(?Model $record, string $column, string $prefix): void
    {
        if ($record && ! $record->{$column}) {
            $record->forceFill([$column => $prefix.$record->id])->saveQuietly();
        }
    }

    private function listHtml(array $points): ?string
    {
        if (! $points) {
            return null;
        }

        return '<ul>'.implode('', array_map(fn ($p) => '<li>'.e($p).'</li>', $points)).'</ul>';
    }

    private function query(string $modelClass)
    {
        $uses = in_array(SoftDeletes::class, class_uses_recursive($modelClass), true);

        return $uses ? $modelClass::withTrashed() : $modelClass::query();
    }

    /** A demo record an administrator moved to trash stays there. */
    private function skipTrashed(Model $record): bool
    {
        return method_exists($record, 'trashed') && $record->trashed();
    }

    private function onlyColumns(string $table, array $values): array
    {
        return array_filter($values, fn ($key) => $this->hasColumn($table, $key), ARRAY_FILTER_USE_KEY);
    }

    private function hasColumn(string $table, string $column): bool
    {
        $this->columns[$table] ??= array_flip(Schema::getColumnListing($table));

        return isset($this->columns[$table][$column]);
    }
}
