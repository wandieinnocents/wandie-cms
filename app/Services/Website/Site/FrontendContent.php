<?php

namespace App\Services\Website\Site;

use App\Http\Controllers\BackEnd\MissionVision\MissionVisionController;
use App\Models\CoreValue;
use App\Models\GalleryAlbum;
use App\Models\GeneralSetting;
use App\Models\Goal;
use App\Models\ImpactStatistic;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\Slider;
use App\Models\SliderPlacement;
use App\Models\SocialLink;
use App\Services\Modules\WebsiteModules;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Website\Configuration\WebsiteSettingsService;
use Illuminate\Support\Collection;

/**
 * Content the public website shows, read from the admin's tables and settings.
 * A switched-off module returns nothing, so its section is left out of the page.
 */
class FrontendContent
{
    /** Used when no WhatsApp number is set in Contact Information. */
    public const DEFAULT_WHATSAPP = '+256706382817';

    public function __construct(private WebsiteModules $modules, private WebsiteSettingsService $settings) {}

    /** Whether a website module (a key in config/website_modules.php) is switched on. */
    public function on(string $module): bool
    {
        $id = config("website_modules.modules.$module.id");

        return $id !== null && $this->modules->isActive((int) $id);
    }

    /** About Us > Background: title, subtitle and text (safe HTML). */
    public function background(): array
    {
        if (! $this->on('background')) {
            return [];
        }
        $s = $this->settings->group('background');

        return array_filter([
            'title' => trim((string) ($s['title'] ?? '')),
            'subtitle' => trim((string) ($s['subtitle'] ?? '')),
            'html' => trim(safe_rich_text($s['background'] ?? '')),
        ]);
    }

    /** About Us > Mission & Vision: the filled-in sections, each with its text, icon and image. */
    public function missionVision(): Collection
    {
        if (! $this->on('mission_vision')) {
            return collect();
        }
        $s = $this->settings->group('mission_vision');

        return collect(MissionVisionController::SECTIONS)
            ->map(fn ($label, $key) => [
                'title' => 'Our '.$label,
                'text' => trim((string) ($s[$key] ?? '')),
                'iconSvg' => feather_icon($s[$key.'_icon'] ?? null),
                'image' => $s[$key.'_image'] ?? null,
            ])
            ->filter(fn ($item) => $item['text'] !== '')
            ->values();
    }

    public function goals(): Collection
    {
        return $this->on('goals') ? $this->ordered(Goal::query())->get() : collect();
    }

    public function coreValues(): Collection
    {
        return $this->on('core_values') ? $this->ordered(CoreValue::query())->get() : collect();
    }

    public function impactStatistics(): Collection
    {
        return $this->on('impact_statistics') ? $this->ordered(ImpactStatistic::query())->get() : collect();
    }

    /** A statistic's number without trailing zeros: 2021.00 → 2021, 4.50 → 4.5. */
    public static function number($value): string
    {
        if (! is_numeric($value)) {
            return (string) $value;
        }

        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    }

    /** Services for the Services page script. */
    public function services(): array
    {
        if (! $this->on('services')) {
            return [];
        }

        return $this->ordered(Service::query())->get()->map(fn (Service $s) => [
            'slug' => $s->slug,
            'title' => $s->title,
            'text' => (string) $s->summary,
            'iconSvg' => feather_icon($s->icon),
            'image' => $s->image,
        ])->values()->all();
    }

    /**
     * Photos for the Gallery page (and the homepage): one active Photos item per photo, filtered
     * on the site by its album (Photo Gallery > Albums). Photos in an inactive album are left out.
     */
    public function gallery(): array
    {
        if (! $this->on('gallery')) {
            return ['items' => [], 'categories' => (object) []];
        }

        $categories = [];
        $items = $this->ordered(GalleryAlbum::query())
            ->whereNotNull('cover_image')->where('cover_image', '!=', '')
            ->whereHas('galleryCategory', fn ($album) => $album->where('is_active', true))
            ->with('galleryCategory')
            ->get()
            ->sortBy(fn ($photo) => [$photo->galleryCategory->sort_order ?? 0, $photo->gallery_category_id, $photo->sort_order, $photo->id])
            ->map(function ($photo) use (&$categories) {
                $album = $photo->galleryCategory;
                $categories[$album->slug] = $album->name;

                return ['src' => $photo->cover_image, 'thumb' => $photo->cover_image, 'caption' => $photo->title, 'cat' => $album->slug];
            })
            ->values()->all();

        return ['items' => $items, 'categories' => (object) $categories];
    }

    /** Sliders shown in a placement (e.g. "home-hero"), within their start and end dates. */
    public function slides(string $placementSlug): Collection
    {
        if (! $this->on('sliders')) {
            return collect();
        }
        $placement = SliderPlacement::query()->where('slug', $placementSlug)->where('is_active', true)->first();
        if (! $placement) {
            return collect();
        }

        return $this->ordered(Slider::query()->where('slider_placement_id', $placement->id))
            ->whereNotNull('image')
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->get();
    }

    /** Contact details and social links the site scripts fill into [data-cfg] and [data-social]. */
    public function siteConfig(): array
    {
        $general = $this->settings->group('general');
        $contact = $this->settings->group('contact');
        $phones = array_values(array_filter(array_map('trim', preg_split('/[,\/;]+/', (string) ($contact['company_phones'] ?? '')))));
        $whatsappNumber = trim((string) (($contact['whatsapp_number'] ?? '') ?: self::DEFAULT_WHATSAPP));
        $whatsapp = preg_replace('/\D+/', '', $whatsappNumber);

        return [
            'company' => $general['site_name'] ?? '',
            'legalName' => $general['site_name'] ?? '',
            'tagline' => $general['tagline'] ?? '',
            'phone' => implode(' / ', $phones),
            'whatsapp' => $whatsapp,
            'whatsappDisplay' => $whatsappNumber,
            'email' => $contact['company_email'] ?? '',
            'address' => $contact['company_address'] ?? '',
            'hours' => $this->on('contact_information') ? ($contact['office_hours'] ?? '') : '',
            'mapEmbed' => $contact['map_embed'] ?? '',
            'social' => $this->socialLinks(),
            'bankAccounts' => GeneralSetting::bankAccounts(),
        ];
    }

    /**
     * Payment methods for the checkout: [{slug, name, online, description}]. Online ones
     * (Pesapal, ...) only once their provider is enabled and configured.
     */
    public function paymentMethods(): array
    {
        try {
            $gateways = app(PaymentGatewayManager::class);

            return PaymentMethod::active()->get(['slug', 'name'])
                ->filter(fn ($m) => $gateways->availableAtCheckout($m->slug))
                ->map(fn ($m) => [
                    'slug' => $m->slug,
                    'name' => $m->name,
                    'online' => $gateways->isOnline($m->slug),
                    'description' => $gateways->isOnline($m->slug) ? $gateways->find($m->slug)->checkoutDescription() : null,
                ])->values()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Logo, footer logo and favicon from Website Settings. The footer logo (for the dark
     * footer) falls back to the logo. Empty values mean none is set.
     */
    public function branding(): array
    {
        $general = $this->settings->group('general');
        $logo = ($general['logo'] ?? null) ?: null;

        return [
            'name' => ($general['site_name'] ?? null) ?: config('app.name'),
            'logo' => $logo,
            'footer_logo' => ($general['footer_logo'] ?? null) ?: $logo,
            'favicon' => ($general['favicon'] ?? null) ?: null,
        ];
    }

    public function socialLinks(): array
    {
        if (! $this->on('social_links')) {
            return [];
        }

        return $this->ordered(SocialLink::query())->get()->filter(fn ($l) => $l->url)->map(fn (SocialLink $l) => [
            'name' => $l->platform,
            'icon' => self::brandKey($l->platform.' '.$l->url) ?? $l->icon,
            'iconSvg' => feather_icon($l->icon),
            'url' => $l->url === '#' ? '#' : web_link($l->url), // as typed, with https:// added when missing
        ])->values()->all();
    }

    /** The site template has brand logos for these networks; anything else uses the admin's icon. */
    private static function brandKey(string $text): ?string
    {
        $text = strtolower($text);
        foreach (['linkedin', 'facebook', 'instagram', 'youtube', 'tiktok', 'whatsapp'] as $brand) {
            if (str_contains($text, $brand)) {
                return $brand;
            }
        }

        return preg_match('/twitter|\bx\b|x\.com/', $text) ? 'x' : null;
    }

    /** Website Configuration > Footer. */
    public function footer(): array
    {
        $footer = $this->on('footer') ? $this->settings->group('footer') : [];

        return [
            'about' => trim((string) ($footer['about_text'] ?? '')),
            'copyright' => trim((string) ($footer['copyright_text'] ?? '')),
            'designer' => trim((string) ($footer['designer_text'] ?? '')),
            'tagline' => trim((string) $this->settings->get('general', 'tagline', '')),
        ];
    }

    private function ordered($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
