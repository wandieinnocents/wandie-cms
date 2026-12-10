<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public information about the current tenant's website.
 * Wraps the array built by SiteController (profile from
 * WebsiteSettingsService::profile() plus the 'seo' settings group).
 */
class SiteResource extends JsonResource
{
    public function toArray($request): array
    {
        $profile = $this->resource['profile'];
        $seo = $this->resource['seo'] ?? [];

        return [
            'tenant_id' => $this->resource['tenant_id'],
            'name' => $profile->company_name ?: $this->resource['tenant_name'],
            'tagline' => $profile->company_tagline,
            'logo' => $this->absoluteUrl($profile->company_logo),
            'contact' => [
                'email' => $profile->company_email,
                'phones' => $profile->company_phones,
                'address' => $profile->company_address,
                'website' => $profile->company_website_url,
            ],
            'seo' => [
                'title' => $seo['default_meta_title'] ?? null,
                'description' => $seo['default_meta_description'] ?? null,
                'keywords' => $seo['default_meta_keywords'] ?? null,
            ],
        ];
    }

    private function absoluteUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return preg_match('#^https?://#', $path) ? $path : url($path);
    }
}
