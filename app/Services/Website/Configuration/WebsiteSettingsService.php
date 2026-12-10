<?php

namespace App\Services\Website\Configuration;

use App\Models\WebsiteSetting;
use Illuminate\Support\Fluent;

/**
 * Website Settings (Website Configuration > Website Settings and the other settings groups).
 * Also the organisation's details: name and logo in 'general', email, phones, address and
 * website in 'contact' (Contact Information).
 */
class WebsiteSettingsService
{
    private array $groups = [];

    private ?Fluent $profile = null;

    /** All values of a settings group, e.g. 'general', 'contact', 'footer', 'mission_vision'. */
    public function group(string $group): array
    {
        if (! array_key_exists($group, $this->groups)) {
            try {
                $this->groups[$group] = WebsiteSetting::group($group);
            } catch (\Throwable $e) {
                $this->groups[$group] = [];
            }
        }

        return $this->groups[$group];
    }

    public function get(string $group, string $key, mixed $default = null): mixed
    {
        return $this->group($group)[$key] ?? $default;
    }

    /**
     * The organisation's details. Property names match the old company record so printed
     * reports keep working, e.g. profile()->company_name. Missing values read as null.
     */
    public function profile(): Fluent
    {
        if ($this->profile === null) {
            $settings = $this->group('general');
            $contact = $this->group('contact');

            $this->profile = new Fluent([
                'company_name' => ($settings['site_name'] ?? null) ?: config('app.name'),
                'company_tagline' => $settings['tagline'] ?? null,
                'company_logo' => $settings['logo'] ?? null,
                'company_email' => $contact['company_email'] ?? null,
                'company_phones' => $contact['company_phones'] ?? null,
                'company_address' => $contact['company_address'] ?? null,
                'company_website_url' => $contact['company_website_url'] ?? null,
            ]);
        }

        return $this->profile;
    }

    /** Call after saving settings so the next read sees the new values. */
    public function forget(): void
    {
        $this->groups = [];
        $this->profile = null;
    }
}
