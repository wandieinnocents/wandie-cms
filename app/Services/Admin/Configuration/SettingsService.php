<?php

namespace App\Services\Admin\Configuration;

use App\Models\User;
use App\Models\WebsiteSetting;
use App\Rules\WebAddress;
use App\Services\Modules\WebsiteModules;
use App\Services\Uploads\UploadService;
use App\Services\Website\Configuration\WebsiteSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * The single-record settings screens (stored as group + key rows in
 * website_settings): Website Settings, Contact Information, Footer, Background
 * and Mission & Vision. The admin screens and the API
 * (/api/v1/admin/settings/{group}) both validate and save through here.
 * "seo" holds the site-wide SEO defaults.
 *
 * Saving only writes the fields sent, so a partial update keeps the rest.
 * An image is replaced by sending a new file and cleared with remove_<field>=1.
 */
class SettingsService
{
    /** API key => group, module (config/website_modules.php), permission prefix, image fields, upload folder. */
    public const GROUPS = [
        'website' => [
            'group' => 'general', 'module' => 'website_settings', 'permission' => 'website-setting',
            'label' => 'Website Settings', 'images' => ['logo', 'footer_logo', 'favicon'], 'folder' => 'website/website_settings',
        ],
        'contact' => [
            'group' => 'contact', 'module' => 'contact_information', 'permission' => 'contact-information',
            'label' => 'Contact Information', 'images' => [], 'folder' => null,
        ],
        'footer' => [
            'group' => 'footer', 'module' => 'footer', 'permission' => 'footer',
            'label' => 'Footer', 'images' => [], 'folder' => null,
        ],
        'background' => [
            'group' => 'background', 'module' => 'background', 'permission' => 'background',
            'label' => 'Background', 'images' => [], 'folder' => null,
        ],
        'seo' => [
            'group' => 'seo', 'module' => 'seo', 'permission' => 'seo',
            'label' => 'SEO defaults', 'images' => [], 'folder' => null,
        ],
        'mission-vision' => [
            'group' => 'mission_vision', 'module' => 'mission_vision', 'permission' => 'mission-vision',
            'label' => 'Mission & Vision', 'images' => ['mission_image', 'vision_image', 'purpose_statement_image'], 'folder' => 'website/mission_vision',
        ],
    ];

    /** Mission & Vision sections: each has its text, an icon and an image. */
    public const MISSION_SECTIONS = [
        'mission' => 'Mission',
        'vision' => 'Vision',
        'purpose_statement' => 'Purpose Statement',
    ];

    public function __construct(
        private UploadService $uploader,
        private WebsiteModules $modules,
        private WebsiteSettingsService $settings,
    ) {}

    public function config(string $key): array
    {
        abort_unless(isset(self::GROUPS[$key]), 404);

        return self::GROUPS[$key];
    }

    public function enabled(string $key): bool
    {
        $id = config('website_modules.modules.'.$this->config($key)['module'].'.id');

        return $id !== null && $this->modules->isActive((int) $id);
    }

    /** The stored values of a group. */
    public function values(string $key): array
    {
        return WebsiteSetting::group($this->config($key)['group']);
    }

    public function rules(string $key): array
    {
        $image = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'];

        return match ($key) {
            'website' => [
                'site_name' => ['nullable', 'string', 'max:255'],
                'tagline' => ['nullable', 'string', 'max:255'],
                'primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'secondary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'default_language' => ['nullable', 'string', 'max:255'],
                'maintenance_message' => ['nullable', 'string', 'max:10000'],
            ] + array_fill_keys(self::GROUPS['website']['images'], $image),
            'contact' => [
                'company_email' => ['nullable', 'email', 'max:255'],
                'company_phones' => ['nullable', 'string', 'max:255'],
                'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{7,30}$/'],
                'company_address' => ['nullable', 'string', 'max:1000'],
                'company_website_url' => ['nullable', new WebAddress, 'max:255'],
                'map_embed' => ['nullable', new WebAddress, 'max:2048'],
                'office_hours' => ['nullable', 'string', 'max:1000'],
            ],
            'footer' => [
                'about_text' => ['nullable', 'string', 'max:10000'],
                'copyright_text' => ['nullable', 'string', 'max:255'],
                'designer_text' => ['nullable', 'string', 'max:255'],
            ],
            'seo' => [
                'default_meta_title' => ['nullable', 'string', 'max:255'],
                'default_meta_description' => ['nullable', 'string', 'max:500'],
                'default_meta_keywords' => ['nullable', 'string', 'max:255'],
            ],
            'background' => [
                'title' => ['nullable', 'string', 'max:255'],
                'subtitle' => ['nullable', 'string', 'max:255'],
                'background' => ['nullable', 'string'],
            ],
            'mission-vision' => collect(self::MISSION_SECTIONS)->keys()->flatMap(fn ($section) => [
                $section => ['nullable', 'string', 'max:10000'],
                $section.'_icon' => ['nullable', 'string', 'max:255'],
                $section.'_image' => $image,
            ])->all(),
            default => abort(404),
        };
    }

    public function attributes(string $key): array
    {
        return match ($key) {
            'website' => ['site_name' => 'organisation name'],
            'contact' => [
                'company_email' => 'email',
                'company_phones' => 'phone numbers',
                'whatsapp_number' => 'WhatsApp number',
                'company_address' => 'address',
                'company_website_url' => 'website address',
            ],
            'mission-vision' => collect(self::MISSION_SECTIONS)->flatMap(fn ($label, $section) => [
                $section.'_icon' => strtolower($label).' icon',
                $section.'_image' => strtolower($label).' image',
            ])->all(),
            default => [],
        };
    }

    /**
     * API access: settings section on, token ability "settings:read|write", and
     * the admin screen's permission ({prefix}-list to read, {prefix}-edit to change).
     */
    public function authorize(User $user, string $key, string $action): void
    {
        abort_unless($this->enabled($key), 404);

        $write = $action === 'edit';
        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || $token->can('settings:write') || (! $write && $token->can('settings:read'));
        abort_unless($abilityOk, 403, 'This token may not '.($write ? 'change' : 'read').' settings.');

        $permission = $this->config($key)['permission'].'-'.$action;
        abort_unless(Gate::forUser($user)->allows($permission), 403, 'You do not have permission to '.$action.' '.$this->config($key)['label'].'.');
    }

    /**
     * Validates the request and saves the fields it carries. Returns the group's values.
     *
     * @throws ValidationException
     */
    public function save(string $key, Request $request): array
    {
        $config = $this->config($key);
        $current = $this->values($key);

        $data = Validator::make($request->all(), $this->rules($key), [], $this->attributes($key))->validate();

        if ($config['images']) {
            $data = $this->uploader->apply($request, $data, $config['images'], $config['folder'], $current);

            // A ticked "Remove" clears the stored image, unless a new one was uploaded.
            foreach ($config['images'] as $field) {
                if ($request->boolean('remove_'.$field) && ! $request->hasFile($field) && ! empty($current[$field])) {
                    $this->uploader->delete($current[$field]);
                    $data[$field] = null;
                }
            }
        }

        WebsiteSetting::saveGroup($config['group'], $data);

        if (in_array($key, ['website', 'contact'], true)) {
            $this->settings->forget();
            forget_company_profile();
        }

        return $this->values($key);
    }

    /** What /api/v1/admin/settings lists for this user. */
    public function available(User $user): array
    {
        return collect(self::GROUPS)
            ->filter(fn ($config, $key) => $this->enabled($key) && Gate::forUser($user)->allows($config['permission'].'-list'))
            ->map(fn ($config, $key) => [
                'key' => $key,
                'label' => $config['label'],
                'fields' => array_keys($this->rules($key)),
                'images' => $config['images'],
                'editable' => Gate::forUser($user)->allows($config['permission'].'-edit'),
            ])->values()->all();
    }
}
