<?php

namespace App\Services\Website\Configuration;

use App\Services\Tenancy\TenantContext;
use App\Services\Website\Site\FrontendContent;

/**
 * Everything a front-end needs on every page: the site's name and profile,
 * default SEO, branding, contact details, social links and footer.
 */
class SiteService
{
    public function __construct(
        private TenantContext $context,
        private WebsiteSettingsService $settings,
        private FrontendContent $content,
    ) {}

    /** Values for App\Http\Resources\V1\SiteResource. */
    public function identity(): array
    {
        $tenant = $this->context->current();

        return [
            'tenant_id' => $tenant->getTenantKey(),
            'tenant_name' => $tenant->name,
            'profile' => $this->settings->profile(),
            'seo' => $this->settings->group('seo'),
        ];
    }

    /** Branding, contact details, social links and footer. */
    public function layout(): array
    {
        $config = $this->content->siteConfig();

        return [
            'branding' => $this->content->branding(),
            'contact_details' => [
                'phone' => $config['phone'],
                'whatsapp' => $config['whatsapp'],
                'whatsapp_display' => $config['whatsappDisplay'],
                'email' => $config['email'],
                'address' => $config['address'],
                'office_hours' => $config['hours'],
                'map_embed' => $config['mapEmbed'],
                'bank_accounts' => $config['bankAccounts'],
            ],
            'social_links' => $config['social'],
            'footer' => $this->content->footer(),
        ];
    }
}
