<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** A call to action band shown on one website page (About, Services, ...). */
class CallToAction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'call_to_actions';

    /** Website pages a call to action can be shown on: key => label. */
    public const PAGES = [
        'home' => 'Homepage',
        'about' => 'About Us',
        'services' => 'Services',
        'programs' => 'Programs',
        'projects' => 'Projects',
        'team_members' => 'Team Members',
        'events' => 'Events',
        'gallery' => 'Photos',
        'videos' => 'Videos',
        'partners' => 'Partners',
        'faqs' => 'FAQs',
        'contact' => 'Contact',
        'blog' => 'Blog',
    ];

    /** Page key => the website module behind that page, where it differs from the key. */
    private const PAGE_MODULES = ['blog' => 'blogs'];

    /**
     * PAGES without the pages of deactivated modules (Activate Modules). Pages with no module
     * of their own (Homepage, About Us, Contact) are always listed.
     */
    public static function activePages(): array
    {
        $modules = app(\App\Services\Modules\WebsiteModules::class);

        return array_filter(self::PAGES, function (string $page) use ($modules) {
            $id = config('website_modules.modules.'.(self::PAGE_MODULES[$page] ?? $page).'.id');

            return $id === null || $modules->isActive((int) $id);
        }, ARRAY_FILTER_USE_KEY);
    }

    protected $fillable = [
        'page',
        'title',
        'subtitle',
        'description',
        'button1_text',
        'button1_url',
        'button1_icon',
        'button2_text',
        'button2_url',
        'button2_icon',
        'background_image',
        'is_active',
        'sort_order',
        'seed_key',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getPageLabelAttribute(): string
    {
        return self::PAGES[$this->page] ?? ucfirst(str_replace('_', ' ', (string) $this->page));
    }

    /**
     * Active calls to action for a website page, in display order.
     * (Not named forPage: that is the query builder's pagination method.)
     */
    public function scopeShownOn($query, string $page)
    {
        return $query->where('page', $page)->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** A button link ready for href: www.example.com gets https://, site paths stay as they are. */
    public static function href(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        return preg_match('#^www\.#i', $url) ? 'https://'.$url : $url;
    }
}
