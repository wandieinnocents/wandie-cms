<?php

use App\Models\Client;
use App\Models\Country;
use App\Models\GeneralSetting;
use App\Models\PermissionCategory;
use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use App\Services\Platform\PlanLimits;
use App\Services\Website\Configuration\WebsiteSettingsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

/**
 * The organisation's details from Website Settings, e.g. company_profile()->company_name.
 * Shortcut for App\Services\Website\Configuration\WebsiteSettingsService::profile().
 */
function company_profile(): Fluent
{
    return app(WebsiteSettingsService::class)->profile();
}

/** Shortcut for WebsiteSettingsService::forget(), used after settings are saved. */
function forget_company_profile(): void
{
    app(WebsiteSettingsService::class)->forget();
}

/**
 * Inline SVG for a Feather icon name chosen in the admin's icon picker (e.g. 'eye'), drawn like the
 * frontend template's own icons. Returns null for an empty or unknown name so a page can fall back.
 * The icon shapes are read from the admin's feather.min.js and cached until that file changes.
 */
function feather_icon(?string $name): ?string
{
    if ($name === null || trim($name) === '') {
        return null;
    }

    $file = public_path('assets/backend_assets/js/feather.min.js');
    if (! is_file($file)) {
        return null;
    }

    $icons = Cache::rememberForever('feather_icons.'.filemtime($file), function () use ($file) {
        // Entries look like eye:'<path …>' or "arrow-up-right":'<line …>'
        preg_match_all("/(?<![\\w-])(?:\"([a-z0-9-]+)\"|([a-z][a-z0-9]*)):'(<[^']*)'/", file_get_contents($file), $matches, PREG_SET_ORDER);
        $map = [];
        foreach ($matches as $match) {
            $map[$match[1] !== '' ? $match[1] : $match[2]] = $match[3];
        }

        return $map;
    });

    $inner = $icons[trim($name)] ?? null;

    return $inner === null ? null
        : '<svg class="ic-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$inner.'</svg>';
}

/**
 * Rich text from the admin, made safe to print on the public website: keeps basic formatting
 * (paragraphs, bold, lists, headings, quotes, links) and removes everything else, including
 * scripts, styles, event handlers and javascript: links.
 */
function safe_rich_text(?string $html): string
{
    $html = trim((string) $html);
    if ($html === '') {
        return '';
    }

    $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'a', 'h2', 'h3', 'h4', 'blockquote'];

    $doc = new DOMDocument;
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $clean = function (DOMNode $node) use (&$clean, $allowed) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
                $node->removeChild($child);

                continue;
            }
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'svg', 'math', 'template', 'noscript'], true)) {
                $node->removeChild($child);

                continue;
            }

            $clean($child);

            if (! in_array($tag, $allowed, true)) {
                // Keep the text, drop the tag.
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            $href = $tag === 'a' ? trim((string) $child->getAttribute('href')) : null;
            foreach (iterator_to_array($child->attributes) as $attribute) {
                $child->removeAttribute($attribute->name);
            }
            if ($tag === 'a') {
                if ($href !== '' && preg_match('#^(https?:|mailto:|tel:|/|\#)#i', $href)) {
                    $child->setAttribute('href', $href);
                    if (preg_match('#^https?:#i', $href)) {
                        $child->setAttribute('rel', 'noopener');
                    }
                }
            }
        }
    };

    $wrapper = $doc->getElementsByTagName('div')->item(0);
    if (! $wrapper) {
        return e(strip_tags($html));
    }
    $clean($wrapper);

    $out = '';
    foreach ($wrapper->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }

    return trim($out);
}

/**
 * URL of a file in public/assets/frontend_assets with its last-modified time as a version,
 * e.g. frontend_asset('css/style.css') -> .../css/style.css?v=1762671642.
 * A changed file gets a new address, so browsers never keep using an old copy.
 */
function frontend_asset(string $path): string
{
    $relative = 'assets/frontend_assets/'.ltrim($path, '/');
    $file = public_path($relative);

    return asset($relative).(is_file($file) ? '?v='.filemtime($file) : '');
}

// short date
function short_date($date)
{
    $short_date = Carbon::parse($date)->format('d M Y');

    return $short_date;
}

function short_date_time($date)
{
    $short_date = Carbon::parse($date)->format('d M Y h:i A');

    return $short_date;
}

// long date
function long_date($date)
{
    $long_date = Carbon::parse($date)->format('d F Y');

    return $long_date;
}

function get_user_fullname_temporary($user_id)
{
    $user = User::find($user_id);
    if ($user) {
        $user_details = $user->first_name.' '.$user->last_name.' '.$user->other_names;
    } else {
        $user_details = '';
    }

    return $user_details;
}

// get user name
function get_user_fullname($user_id, $user_details = null)
{
    // if user details exists, then run the function //picks user details from individual controller methods returning data
    // this avoids looping in blades
    if (! is_null($user_details)) {
        if (isset($user_details[$user_id])) {
            return $user_details[$user_id]->first_name.' '.$user_details[$user_id]->last_name.' '.$user_details[$user_id]->other_names;
        }

        return '';
    }

    return '';
}

function get_user_details($user_id, $user_details = null)
{
    if (! is_null($user_details)) {
        if (isset($user_details[$user_id])) {
            return $user_details[$user_id];
        }

        return '';
    }

    return '';
}

// get client name
function get_client_name($client_id)
{
    $client = Client::find($client_id);

    return $client?->display_name ?? '';
}

// get user details
function get_user_info($user_id)
{
    $user_info = User::find($user_id) ?? '';

    return $user_info;
}

// get status //1=active //2=inactive
function get_status_message($status_id)
{
    if ($status_id == 1) {
        return 'Active';
    } elseif ($status_id == 2) {
        return 'Inactive';
    }
}

function get_status_message_badge($status_id)
{
    if ($status_id == 1) {
        return '<span class="badge bg-success">Active</span>';
    } elseif ($status_id == 2) {
        return '<span class="badge bg-danger">InActive</span>';
    }
}

/**
 * Badge for a dynamic \App\Models\Status record (project/task statuses).
 */
function get_dynamic_status_badge(?Status $status)
{
    if (! $status) {
        return '<span class="badge bg-secondary">Unknown</span>';
    }

    $color = $status->color ?: 'secondary';

    return '<span class="badge bg-'.e($color).'">'.e($status->name).'</span>';
}

/**
 * Badge for the automatic project health indicator (On Track / At Risk / Overdue).
 */
function get_health_badge(?string $health)
{
    if (! $health) {
        return '';
    }

    $colors = [
        'On Track' => 'success',
        'At Risk' => 'warning',
        'Overdue' => 'danger',
    ];

    $color = $colors[$health] ?? 'secondary';

    return '<span class="badge bg-'.$color.'">'.e($health).'</span>';
}

function get_yes_or_no_badge($status_id)
{
    if ($status_id == 1) {
        return '<span class="badge bg-success">Yes</span>';
    } elseif ($status_id == 2) {
        return '<span class="badge bg-danger">No</span>';
    }
}

// project priority
function get_priority_badge($priority_id)
{
    if ($priority_id == 1) {
        return '<span class="badge bg-success">Low</span>';
    } elseif ($priority_id == 2) {
        return '<span class="badge bg-warning">Medium</span>';
    } elseif ($priority_id == 3) {
        return '<span class="badge bg-danger">High</span>';
    } elseif ($priority_id == 4) {
        return '<span class="badge bg-dark">Urgent</span>';
    } else {
        return '<span class="badge bg-secondary">Unknown</span>'; // Default case
    }
}

// get payment status
// function get_payment_method($status_id){
//     if ($status_id == 1) {
//         return '<span class="badge bg-warning">Cash</span>';
//     } elseif ($status_id == 2) {
//         return '<span class="badge bg-primary">Mobile Money</span>';
//     } elseif ($status_id == 3) {
//         return '<span class="badge bg-success">Bank Transfer</span>';
//     } else {
//         return '<span class="badge bg-secondary">Unknown</span>'; // Default case
//     }
// }

// get payment method
function get_payment_method($id)
{
    if ($id == 1) {
        return 'Cash';
    } elseif ($id == 2) {
        return 'Mobile Money';
    } elseif ($id == 3) {
        return 'Bank Transfer';
    }
}

// get country name
function get_country_name($country_id)
{
    $country = Country::find($country_id);

    return $country->country_name ?? '';
}

// bar code
function getDNS1DBarcodePNG($id)
{
    $code = sprintf('%04u', $id);
    $type = 'S25';
    $barCode = DNS1D::getBarcodePNG($code, 'C39', 3, 33);

    // echo '<img src="data:image/png,' . $barCode . '" alt=""   />';
    echo '<img src="data:image/png;base64,'.$barCode.'" alt="" />';
}

// get product name
function get_product_name($id)
{
    $product = Product::find($id);

    return $product->product_name ?? '';
}

// enable dynamic price types (Retail/Wholesale/...) on products
function is_price_type_enabled()
{
    // Price Types are not used in this project, so they are always off.
    return false;

    // $general_settings_record = GeneralSetting::first();
    // $decode_general_settings = !empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
    // return isset($decode_general_settings['price_type']) && $decode_general_settings['price_type'] == 2;
}

/**
 * Whether products can have variants (size & colour), from Settings > Product Settings.
 * Not saved yet means on, which is how products worked before the setting existed.
 */
function is_product_variants_enabled()
{
    // Product variants (size & colour) are switched off for now: not required in this project.
    // To bring them back, restore the lines below and uncomment the variant code in
    // products/create, products/edit, ProductService and the General Settings switch.
    // $general_settings_record = GeneralSetting::first();
    // $decode_general_settings = !empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
    // return ($decode_general_settings['product_variants'] ?? 2) == 2;
    return false;
}

// check if client phone is required (when creating/editing clients)
function is_client_phone_required()
{
    $general_settings_record = GeneralSetting::first();
    $decode_general_settings = ! empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;

    return isset($decode_general_settings['client_phone_required']) && $decode_general_settings['client_phone_required'] == 2;
}

// keep only valid #rrggbb hex values; anything else (blank, stray injection attempt) falls back to the shipped default

function get_project_settings(): array
{
    static $cached = null;

    if ($cached !== null) {
        return $cached;
    }

    $general_settings_record = GeneralSetting::first();
    $decoded = ! empty($general_settings_record->settings)
        ? json_decode($general_settings_record->settings, true)
        : [];

    $cached = [
        'project_client_enabled' => $decoded['project_client_enabled'] ?? 1,
    ];

    return $cached;
}

/** Disabled by default - most projects (internal, marketing, operations, etc.) are not tied to a client. */
function is_project_client_enabled(): bool
{
    $settings = get_project_settings();

    return (int) ($settings['project_client_enabled'] ?? 1) === 2;
}

// get date format
function carbon_date_format($date)
{
    $date_format = Carbon::parse($date)->format('Y-m-d');

    return $date_format;
}

// get todays current date
function get_todays_date()
{
    $todays_date = Carbon::now()->toDateString();

    return $todays_date;
}

// Is a module switched on (Activate Modules) and included in the tenant's plan?
function is_module_active($module_id)
{
    if (! app(PlanLimits::class)->allowsModule((int) $module_id)) {
        return false;
    }

    try {
        return (bool) PermissionCategory::where('id', $module_id)->value('is_module_active');
    } catch (Throwable $e) {
        return false;
    }
}

// Kept for the views that call it. A deactivated module is now off for everyone, Super Admin
// included (Activate Modules), so this is the same as is_module_active().
function is_module_active_or_super_admin($module_id)
{
    return is_module_active($module_id);
}

/**
 * The upload root (relative to public/) for the current context:
 *   uploads/tenants/<tenant id>   inside a tenant
 *   uploads                       on the central platform
 */
function upload_root(): string
{
    $tenant = function_exists('tenancy') && tenancy()->initialized ? tenant() : null;

    return $tenant ? 'uploads/tenants/'.$tenant->getTenantKey() : 'uploads';
}

/**
 * Public upload directory (relative to public/), e.g. uploads/tenants/acme/product_images/
 */
function public_upload_path(string $folder): string
{
    $relative = upload_root().'/'.trim($folder, '/').'/';
    $absolute = public_path($relative);
    if (! is_dir($absolute)) {
        mkdir($absolute, 0755, true);
    }

    return $relative;
}

/**
 * The absolute path of a stored upload URL, or null when it is not a file this
 * context may touch. Allowed: public/uploads, except other tenants' folders
 * (uploads/tenants/<other id>). Files from before per-tenant folders, directly
 * under public/uploads, stay usable by the tenant that stores their URL.
 */
function owned_upload_file(?string $url): ?string
{
    $path = ltrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
    if ($path === '') {
        return null;
    }

    $absolute = realpath(public_path($path));
    $root = realpath(public_path('uploads'));
    if (! $absolute || ! $root || ! str_starts_with($absolute, $root.DIRECTORY_SEPARATOR) || ! is_file($absolute)) {
        return null;
    }

    $tenants = $root.DIRECTORY_SEPARATOR.'tenants'.DIRECTORY_SEPARATOR;
    if (str_starts_with($absolute, $tenants)) {
        $own = realpath(public_path(upload_root()));
        if (! $own || $own === $root || ! str_starts_with($absolute, $own.DIRECTORY_SEPARATOR)) {
            return null;
        }
    }

    return $absolute;
}

/**
 * Deletes a file stored via public_upload_url(). Anything outside the current
 * context's uploads (see owned_upload_file()) is left alone.
 */
function delete_public_upload(?string $url): void
{
    if ($absolute = owned_upload_file($url)) {
        unlink($absolute);
    }
}

/**
 * Copies a file stored via public_upload_url() and returns the new file's URL,
 * or null when the original is missing or not the current context's upload.
 */
function copy_public_upload(?string $url, string $folder): ?string
{
    $source = owned_upload_file($url);
    if (! $source) {
        return null;
    }

    $name = Str::random(32).'.'.pathinfo($source, PATHINFO_EXTENSION);

    return copy($source, public_path(public_upload_path($folder).$name)) ? public_upload_url($folder, $name) : null;
}

/**
 * A web address ready to use in a link: www.example.com becomes https://www.example.com.
 */
function web_link(?string $address): string
{
    $address = trim((string) $address);

    if ($address === '') {
        return '';
    }

    return preg_match('~^https?://~i', $address) ? $address : 'https://'.$address;
}

/**
 * Root-relative URL (/uploads/[tenants/<id>/]<folder>/<file>) for a file stored via public_upload_path().
 * No domain is stored, so the same database works locally and on any live domain.
 */
function public_upload_url(string $folder, string $filename): string
{
    return '/'.public_upload_path($folder).ltrim($filename, '/');
}
