<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\Shop\OrderController;
use App\Http\Middleware\EnsurePlatformAbility;
use App\Http\Requests\Website\ContactMessageRequest;
use App\Http\Requests\Website\PlaceOrderRequest;
use App\Http\Requests\Website\QuotationRequest;
use App\Http\Requests\Website\VolunteerApplicationRequest;
use App\Models\Order;
use App\Models\Tenant;
use App\Services\Admin\AdminRecordService;
use App\Services\Admin\AdminRegistry;
use App\Services\Admin\Configuration\SettingsService;
use App\Services\Admin\Reports\StockReportService;
use App\Services\Api\Docs\ApiFieldCatalog;
use App\Services\Platform\GeographyService;
use App\Services\Platform\SignupService;
use App\Services\Platform\TenantManager;
use App\Services\Website\Content\ContentRegistry;
use App\Services\Website\Content\ContentService;
use App\Services\Website\Pages\PageHeroService;
use App\Services\Website\Shop\CartService;
use App\Services\Website\Shop\ShopProducts;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Writes the Postman collection (and two environments) for the whole API:
 *   - the platform API (/api/platform/v1 on the central domain)
 *   - the site API (/api/v1 on each site's host): account, website content,
 *     contact feedback, volunteering, shop, back office
 * Request fields are read from the validation rules that really run
 * (ApiFieldCatalog), so the collection cannot drift from the code.
 *
 *   php artisan api:postman            # uses the first site for the rules
 *   php artisan api:postman --tenant=demo
 */
class ApiPostmanCommand extends Command
{
    protected $signature = 'api:postman
        {--tenant= : Site whose database is used to read the rules (default: the first site)}
        {--path=documentation/postman/wandie-cms.postman_collection.json : Where to write the collection}
        {--base-url=http://demo.wandiecms.test/api/v1 : Default value of the base_url variable (a site API)}
        {--platform-url=http://wandiecms.test/api/platform/v1 : Default value of the platform_url variable}';

    protected $description = 'Generate the Postman collection and environments for the platform and site APIs';

    private const SITE = '{{base_url}}';

    private const PLATFORM = '{{platform_url}}';

    private ApiFieldCatalog $catalog;

    /** Collection variables that hold ids saved by Create requests: name => default. */
    private array $idVariables = [];

    public function handle(): int
    {
        $tenant = $this->option('tenant') ? Tenant::find($this->option('tenant')) : Tenant::query()->first();
        if (! $tenant) {
            $this->error('No site found to read the rules from. Create one or pass --tenant=<id>.');

            return self::FAILURE;
        }

        $this->catalog = new ApiFieldCatalog;

        // The platform folder is built outside any tenant (central rules and tables).
        $platform = $this->platformFolder();

        tenancy()->initialize($tenant);
        $site = [
            $this->accountFolder(),
            $this->websiteFolder(),
            $this->contactFeedbackFolder(),
            $this->volunteeringFolder(),
            $this->shopFolder(),
            $this->adminFolder(),
        ];
        tenancy()->end();

        $collection = [
            'info' => [
                'name' => 'Wandie CMS API',
                'description' => $this->introduction(),
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'auth' => ['type' => 'bearer', 'bearer' => [['key' => 'token', 'value' => '{{token}}', 'type' => 'string']]],
            'event' => [$this->script('test', $this->envelopeTest())],
            'variable' => array_merge($this->connectionVariables(), collect($this->idVariables)
                ->map(fn ($value, $key) => ['key' => $key, 'value' => $value])->values()->all()),
            'item' => array_merge([$platform], $site),
        ];

        $file = base_path($this->option('path'));
        @mkdir(dirname($file), 0775, true);
        $this->writeJson($file, $collection);
        $this->writeEnvironments(dirname($file));

        $count = substr_count(json_encode($collection), '"request":');
        $this->info("Wrote {$this->option('path')} ($count requests) and the local / production environments.");
        foreach ($this->catalog->problems as $module => $problem) {
            $this->warn("  $module: fields not read ($problem)");
        }

        return self::SUCCESS;
    }

    /* ------------------------------------------------------------------
     | 0. Platform API
     * ----------------------------------------------------------------*/

    private function platformFolder(): array
    {
        $p = ['host' => self::PLATFORM];
        $tenant = ['vars' => ['tenant' => '{{tenant_id}}']];

        $account = $this->folder('Account', 'Platform admins only (central accounts, not site users).', [
            $this->request('Get a platform token (run this first)', 'POST', 'auth/token', $p + [
                'auth' => 'none',
                'json' => ['email' => '{{platform_email}}', 'password' => '{{platform_password}}', 'device_name' => 'postman', 'abilities' => ['*'], 'expires_in_days' => 30],
                'description' => "Saves the token in `platform_token`; every platform request uses it.\n\n"
                    .'`abilities` (optional, default `["*"]`): '.implode(', ', array_map(fn ($a) => "`$a`", EnsurePlatformAbility::ABILITIES))
                    .". A write ability includes read.\n\n`expires_in_days` (optional, 1-365): the token stops working after that.",
                'test' => $this->saveFromResponse(['platform_token' => 'body.data.token'], 201),
            ]),
            $this->request('Me', 'GET', 'me', $p),
            $this->request('My tokens', 'GET', 'auth/tokens', $p + ['description' => "This admin's tokens (never the secret), newest first. `current` marks the one making this request.\n\nSaves the newest *other* token's id (not the one in use) in `platform_token_id`.",
                'test' => $this->saveFromResponse(['platform_token_id' => '(body.data.find(t => !t.current) || {}).id'], 200)]),
            $this->request('Revoke one of my tokens', 'DELETE', 'auth/tokens/:id', $p + ['vars' => ['id' => '{{platform_token_id}}'],
                'description' => 'For a lost or leaked token. Only your own tokens; 404 otherwise.']),
            $this->request('Revoke this token', 'DELETE', 'auth/token', $p),
        ]);

        $sites = $this->folder('Sites', 'Ability `tenants:read` to read, `tenants:write` to change.', [
            $this->request('Plans', 'GET', 'plans', $p + ['description' => 'The plans a site can be on, with their limits.']),
            $this->request('List sites', 'GET', 'tenants', $p + ['query' => [
                ['key' => 'search', 'value' => '', 'disabled' => true, 'description' => 'Id or name.'],
                ['key' => 'filter[status]', 'value' => 'active', 'disabled' => true, 'description' => 'active or suspended'],
                ['key' => 'filter[plan]', 'value' => '', 'disabled' => true],
                ['key' => 'page', 'value' => '1', 'disabled' => true],
                ['key' => 'per_page', 'value' => '25', 'disabled' => true, 'description' => '1-100'],
            ]]),
            $this->request('Show a site', 'GET', 'tenants/:tenant', $p + $tenant + [
                'description' => 'Domains, pending domains with their DNS record, webhook secret, plan limits and the latest usage figures.',
            ]),
            $this->request('Request a site', 'POST', 'tenants', $p + [
                'fields' => $this->catalog->rules(TenantManager::provisionRules()),
                'json' => ['name' => 'Acme Ltd', 'subdomain' => 'acme', 'admin_name' => 'Site Administrator', 'admin_email' => 'admin@acme.com', 'admin_password' => 'Choose-a-strong-1', 'custom_domain' => null, 'send_credentials' => false],
                'description' => '**Nothing is created yet**: like every new site, it waits for approval (202). Approve it with *Sign-up requests → Approve*; '
                    ."the site, its database and its only user, the Super Admin, are then created in the background.\n\n"
                    .'Without `admin_password` one is generated and emailed. A `custom_domain` is added once the site exists, waiting for DNS. '
                    .'422 when the subdomain or custom domain is already on the platform or requested.',
                'test' => $this->saveFromResponse(['signup_id' => 'body.data.id'], 202),
            ]),
            $this->request('Update a site', 'PATCH', 'tenants/:tenant', $p + $tenant + [
                'fields' => $this->optional($this->catalog->rules(TenantManager::settingsRules(partial: true))),
                'json' => ['contact_email' => 'ops@acme.com', 'frontend_url' => 'https://www.acme.com', 'webhook_url' => 'https://www.acme.com/api/wandie-webhook'],
                'description' => 'Fields you leave out keep their value. Setting a `webhook_url` creates a webhook secret when there is none.',
            ]),
            $this->request('Suspend a site', 'POST', 'tenants/:tenant/suspend', $p + $tenant + ['description' => 'The website, admin and API of the site answer 403 until it is activated.']),
            $this->request('Activate a site', 'POST', 'tenants/:tenant/activate', $p + $tenant),
            $this->request('Collect usage now', 'POST', 'tenants/:tenant/usage', $p + $tenant + ['description' => 'Normally collected hourly (`tenants:usage`).']),
            $this->request('Delete a site', 'DELETE', 'tenants/:tenant', $p + $tenant + [
                'json' => ['confirm_id' => '{{tenant_id}}'],
                'description' => "**Drops the site's database.** An imported legacy site is only detached (its database is kept).\n\nSend the site id as `confirm_id`.",
            ]),
        ]);

        $domains = $this->folder('Domains', "A custom domain is pending until its DNS TXT record is found, then it goes live.\n\nThe plan limits how many custom domains a site may have.", [
            $this->request('Add a custom domain', 'POST', 'tenants/:tenant/domains', $p + $tenant + [
                'json' => ['domain' => '{{domain}}'],
                'description' => 'Returns `data.dns_record` (type, name, value): the record the client must create.',
            ]),
            $this->request('Verify a domain', 'POST', 'tenants/:tenant/domains/:domain/verify', $p + ['vars' => ['tenant' => '{{tenant_id}}', 'domain' => '{{domain}}'],
                'description' => '422 while the TXT record is not found (DNS changes can take up to an hour).']),
            $this->request('Remove a domain', 'DELETE', 'tenants/:tenant/domains/:domain', $p + ['vars' => ['tenant' => '{{tenant_id}}', 'domain' => '{{domain}}'],
                'description' => 'Removes a live or pending domain. A site keeps at least one domain.']),
        ]);

        $support = $this->folder('Support', '', [
            $this->request('Reset a site user password', 'POST', 'tenants/:tenant/reset-password', $p + $tenant + [
                'json' => ['email' => null, 'send_email' => false],
                'description' => "Without `email`: the site's first Super Admin. The user's API tokens are revoked.\n\n"
                    .'The new password is returned in `data.password`, or emailed (and not returned) with `send_email=true`.',
            ]),
            $this->request('Rotate the webhook secret', 'POST', 'tenants/:tenant/webhook/rotate', $p + $tenant + ['description' => 'Returns the new secret. Update it in the front-end.']),
            $this->request('Send a test webhook', 'POST', 'tenants/:tenant/webhook/test', $p + $tenant + ['description' => 'Sends a `content.test` event to the site\'s webhook URL now. 422 when it fails.']),
        ]);

        $backups = $this->folder('Backups', 'One zip per backup: the database and the site\'s files. Made daily by the scheduler too.', [
            $this->request('List backups', 'GET', 'tenants/:tenant/backups', $p + $tenant),
            $this->request('Create a backup', 'POST', 'tenants/:tenant/backups', $p + $tenant + [
                'test' => $this->saveFromResponse(['backup' => 'body.data.name'], 201),
            ]),
            $this->request('Download a backup', 'GET', 'tenants/:tenant/backups/:backup', $p + ['vars' => ['tenant' => '{{tenant_id}}', 'backup' => '{{backup}}'],
                'description' => 'Returns the zip file. Use **Send and Download** in Postman.']),
            $this->request('Restore a backup', 'POST', 'tenants/:tenant/backups/:backup/restore', $p + ['vars' => ['tenant' => '{{tenant_id}}', 'backup' => '{{backup}}'],
                'json' => ['confirm_id' => '{{tenant_id}}'],
                'description' => "**Replaces the site's database and files.** A safety backup of the current state is made first (`data.safety_backup`).\n\nSend the site id as `confirm_id`."]),
        ]);

        $geography = [];
        $service = app(GeographyService::class);
        foreach (GeographyService::TYPES as $type => $config) {
            $var = 'geo_'.$type.'_id';
            $this->idVariables[$var] = '1';
            $fields = $this->catalog->rules($this->geographyRules($service, $type));
            $vars = ['vars' => ['id' => '{{'.$var.'}}']];
            $query = [['key' => 'search', 'value' => '', 'disabled' => true]];
            if ($config['parent']) {
                $query[] = ['key' => 'parent', 'value' => '1', 'disabled' => true, 'description' => 'Id of a row in '.$config['parent']['type'].'.'];
            }
            $query[] = ['key' => 'per_page', 'value' => '50', 'disabled' => true, 'description' => '1-500'];

            $geography[] = $this->folder($config['label'], '', [
                $this->request("List {$config['label']}", 'GET', "geography/$type", $p + ['query' => $query]),
                $this->request("Show one ($type)", 'GET', "geography/$type/:id", $p + $vars),
                $this->request("Create ($type)", 'POST', "geography/$type", $p + ['fields' => $fields,
                    'test' => $this->saveFromResponse([$var => 'body.data.id'], 201)]),
                $this->request("Update ($type)", 'PATCH', "geography/$type/:id", $p + $vars + ['fields' => $this->optional($fields),
                    'description' => 'Fields you leave out keep their value.']),
                $this->request("Delete ($type)", 'DELETE', "geography/$type/:id", $p + $vars + [
                    'description' => '422 while it still has '.($config['child'] ? str_replace('_', '-', $config['child']) : 'children').'.']),
            ]);
        }

        $signup = $this->folder('Sign-up (public)', 'For a separate marketing site. No token. Answers 404 unless `SIGNUP_ENABLED=true`.', [
            $this->request('Is this address free?', 'GET', 'signup/check', $p + ['auth' => 'none',
                'query' => [['key' => 'subdomain', 'value' => 'mysite']],
                'description' => '`available` and the full address (`subdomain`) the site would get.']),
            $this->request('Sign up for a new site', 'POST', 'signup', $p + ['auth' => 'none',
                'fields' => $this->catalog->rules(app(SignupService::class)->rules()),
                'json' => ['name' => 'My Organisation', 'subdomain' => 'mysite', 'email' => 'owner@example.com', 'terms' => true],
                'description' => '202 with status `awaiting_approval`: nothing is created until a platform admin approves the request (**Approve a sign-up** below); then the site is created in the background and the sign-in details are emailed to `email`. '
                    ."Rate limited to 3 per 10 minutes per visitor.\n\nSaves `data.id` in `signup_id` to follow it below.",
                'test' => $this->saveFromResponse(['signup_id' => 'body.data.id'], 202)]),
            $this->request('Sign-up progress', 'GET', 'signup/:id', $p + ['auth' => 'none', 'vars' => ['id' => '{{signup_id}}'],
                'description' => "`status`: awaiting_approval, rejected, pending (approved, being created), ready (with `login_url`), email_failed (site made, email not sent: the platform team sends new details) or failed. `message` is a sentence for the person.\n\nPoll every minute or so while it is awaiting approval."]),
        ]);

        $oversight = $this->folder('Oversight', 'What happened on the platform.', [
            $this->request('Activity log', 'GET', 'audit', $p + ['query' => [
                ['key' => 'filter[tenant]', 'value' => '{{tenant_id}}', 'disabled' => true],
                ['key' => 'filter[action]', 'value' => 'tenants.', 'disabled' => true, 'description' => 'Starts with, e.g. `tenants.suspend`, `tenants.backups`, `signup.`'],
                ['key' => 'filter[via]', 'value' => 'api', 'disabled' => true, 'description' => 'console, api or system'],
                ['key' => 'filter[user]', 'value' => '', 'disabled' => true, 'description' => 'Platform admin id'],
                ['key' => 'filter[from]', 'value' => now()->startOfMonth()->toDateString(), 'disabled' => true],
                ['key' => 'filter[to]', 'value' => now()->toDateString(), 'disabled' => true],
                ['key' => 'per_page', 'value' => '50', 'disabled' => true, 'description' => '1-200'],
            ], 'description' => "Every change made in the console or the platform API (who, what, which site, when) plus sign-up events. Route parameters only, never request bodies.\n\nAbility `audit:read` (or `*`)."]),
            $this->request('Sign-ups', 'GET', 'signups', $p + ['query' => [
                ['key' => 'filter[status]', 'value' => 'awaiting_approval', 'disabled' => true, 'description' => 'awaiting_approval, rejected, pending, ready, email_failed or failed'],
                ['key' => 'search', 'value' => '', 'disabled' => true, 'description' => 'Email, address or name'],
            ], 'description' => 'Self-service sign-ups with their error and review, newest first. Ability `tenants:read`.']),
            $this->request('Approve a sign-up', 'POST', 'signups/:id/approve', $p + ['vars' => ['id' => '{{signup_id}}'],
                'json' => ['plan' => config('plans.signup_plan'), 'note' => 'Checked by phone'],
                'description' => "Creates the site in the background (database, admin) and emails the sign-in details. `plan` defaults to `SIGNUP_PLAN`.\n\n"
                    .'422 when the sign-up was already reviewed or its address was taken meanwhile. Ability `tenants:write`.']),
            $this->request('Reject a sign-up', 'POST', 'signups/:id/reject', $p + ['vars' => ['id' => '{{signup_id}}'],
                'json' => ['reason' => 'We could not verify your organisation.', 'notify' => true],
                'description' => "Nothing is created and the address becomes free again. `reason` is emailed to the person unless `notify` is false (e.g. obvious spam).\n\n"
                    .'422 when already reviewed. Ability `tenants:write`.']),
        ]);

        $folder = $this->folder('0. Platform (central)', "The platform API, on the **central** domain (`platform_url`), for platform admins: create and manage sites, their domains and backups, and the shared geography.\n\n"
            .'Run **Account → Get a platform token** first. Site tokens do not work here, and platform tokens do not work on site APIs.', [
                $account, $signup, $sites, $domains, $support, $backups, $oversight,
                $this->folder('Geography', "Shared by every site (central database). Ability `geography:read` / `geography:write`.\n\nSites read it at `{{base_url}}/geography/{type}`.", $geography),
            ]);
        $folder['auth'] = ['type' => 'bearer', 'bearer' => [['key' => 'token', 'value' => '{{platform_token}}', 'type' => 'string']]];

        return $folder;
    }

    /** Geography rules as the platform validates them (uniqueness is described, not run). */
    private function geographyRules(GeographyService $service, string $type): array
    {
        $config = $service->config($type);
        $rules = [$config['name'] => 'required|string|max:190'];
        if ($config['parent']) {
            $rules[$config['parent']['column']] = 'required|integer|exists:central.'.$config['parent']['type'].',id';
        }
        foreach (array_keys($config['extra']) as $column) {
            $rules[$column] = 'required|string|max:20';
        }

        return $rules;
    }

    /* ------------------------------------------------------------------
     | 1. Account
     * ----------------------------------------------------------------*/

    private function accountFolder(): array
    {
        $login = $this->request('Get a token (run this first)', 'POST', 'auth/token', [
            'auth' => 'none',
            'json' => ['email' => '{{email}}', 'password' => '{{password}}', 'device_name' => 'postman', 'abilities' => ['*']],
            'description' => "Signs in a user of this site and saves the token in `token` (and its id in `token_id`); every site request uses it.\n\n"
                ."Set the `email` and `password` variables first.\n\n"
                ."**abilities** (optional, default `[\"*\"]` = everything the user's permissions allow). Limit a token to what an app needs:\n"
                ."- `content:read` / `content:write`: all website content (read = drafts and trash)\n"
                ."- `<module>:read` / `<module>:write`: one module, e.g. `blogs:write`, `products:read`\n"
                ."- `admin:read` / `admin:write`: the whole back office\n"
                ."- `settings:read` / `settings:write`: website settings, contact details, footer, background, mission & vision\n"
                ."- `reports:read`: stock reports\n\n"
                .'**expires_in_days** (optional, 1-365): the token stops working after that.',
            'test' => $this->saveFromResponse(['token' => 'body.data.token', 'token_id' => "body.data.token.split('|')[0]"], 201),
        ]);

        return $this->folder('1. Account', 'Get a token, see who you are, manage your tokens. Requests go to the site\'s own host (`base_url`).', [
            $login,
            $this->request('Me', 'GET', 'me', ['description' => 'The signed-in user, their roles and the abilities of this token.']),
            $this->request('My tokens', 'GET', 'auth/tokens', ['description' => 'Every token of the signed-in user (name, abilities, last used, expiry). The secret part is never shown.']),
            $this->request('Revoke one of my tokens', 'DELETE', 'auth/tokens/:id', ['vars' => ['id' => '{{token_id}}'], 'description' => 'E.g. a lost device. Ids come from **My tokens**.']),
            $this->request('Revoke this token', 'DELETE', 'auth/token'),
        ]);
    }

    /* ------------------------------------------------------------------
     | 2. Website content
     * ----------------------------------------------------------------*/

    private function websiteFolder(): array
    {
        $none = ['auth' => 'none'];
        $site = $this->folder('Site and pages', 'Public: no token needed.', [
            $this->request('Site settings', 'GET', 'site', $none + ['description' => 'Name, profile, SEO, branding, contact details, social links, footer.']),
            $this->request('Modules switched on', 'GET', 'modules', $none),
            $this->request('Pages', 'GET', 'pages', $none),
            $this->request('One page (hero, calls to action)', 'GET', 'pages/:page', $none + ['vars' => ['page' => 'home']]),
            $this->request('About page', 'GET', 'about', $none + ['description' => 'Background, mission & vision, current goal, core values.']),
        ]);

        $geography = [];
        foreach (GeographyService::TYPES as $type => $config) {
            $query = [['key' => 'search', 'value' => '', 'disabled' => true]];
            if ($config['parent']) {
                $query[] = ['key' => 'parent', 'value' => '1', 'disabled' => true, 'description' => 'Id of a row in '.$config['parent']['type'].'.'];
            }
            $geography[] = $this->request("List {$config['label']}", 'GET', "geography/$type", $none + ['query' => $query]);
        }
        $geography[] = $this->request('Show one (countries)', 'GET', 'geography/countries/:id', $none + ['vars' => ['id' => '1']]);

        $sections = [];
        foreach (ContentRegistry::SERVICES as $class) {
            $sections[$this->section($class)][] = $this->contentModule(app($class));
        }

        return $this->folder('2. Website content', "Lists and single records are public (active and published only).\n\n"
            ."**Editors** (token with `<module>:read` or `content:read` and the module's list permission) add `?status=all`, `inactive` or `trashed` to see drafts and the trash.\n\n"
            ."Create, update, delete, toggle, duplicate, restore and permanent delete need a token with `<module>:write` or `content:write`, the user's permission for that action, and a plan that allows API writes.",
            array_merge([$site, $this->folder('Geography (lookups)', 'Read-only, shared by every site (managed on the platform). Use the ids for fields such as `country_id`, `district_id`.', $geography)],
                collect($sections)->map(fn ($items, $name) => $this->folder($name, '', $items))->values()->all()));
    }

    private function contentModule(ContentService $service): array
    {
        $d = $service->describe();
        $key = $d['key'];
        $var = $this->idVariable($key);
        $byId = ['vars' => ['id' => '{{'.$var.'}}']];
        $ability = "Token ability `$key:write` or `content:write`, plus the user's permission.";

        $query = $this->listQuery($d);
        $query[] = ['key' => 'status', 'value' => 'all', 'disabled' => true,
            'description' => 'public (default), all, inactive or trashed. Anything but public needs a token.'];

        $items = [
            $this->request("List {$d['label']}", 'GET', $key, ['auth' => 'none', 'query' => $query,
                'description' => 'Public. Send a token and `status` to include drafts or the trash.']),
            $this->request("Show one ($key)", 'GET', "$key/:key", ['auth' => 'none', 'vars' => ['key' => '{{'.$var.'}}'],
                'query' => [['key' => 'status', 'value' => 'all', 'disabled' => true, 'description' => 'Needs a token.']],
                'description' => 'By slug or id.']),
        ];
        if ($key === 'resources') {
            $items[] = $this->request('Download the file', 'GET', 'resources/:key/download', ['auth' => 'none', 'vars' => ['key' => '{{'.$var.'}}'],
                'description' => "Answers the file and adds one to the resource's `download_count`. By slug or id.\n\n"
                    ."In a website, link to this address instead of `file`: `<a href=\".../resources/annual-report/download\">`. Opening the `file` address works too but is not counted.\n\n"
                    .'For the most downloaded first, list with `sort=-download_count`.']);
        }

        if ($d['writable']) {
            $fields = $this->catalog->content($service);
            $items = array_merge($items, $this->writeRequests($key, $key, $var, $fields, $ability, 'Moves the record to the trash. Restore it, or delete it for good, below.'));
            $items[] = $this->request("Switch on / off ($key)", 'PATCH', "$key/:id/toggle", $byId + ['description' => $ability.' Flips `is_active`.']);
            if ($d['duplicable'] ?? false) {
                $items[] = $this->request("Duplicate ($key)", 'POST', "$key/:id/duplicate", $byId + [
                    'description' => "Copies the record as the admin list's copy button does (new title, slug and files; the copy starts switched off).\n\nNeeds the create permission. Saves the copy's id in `$var`.",
                    'test' => $this->saveFromResponse([$var => 'body.data.id'], 201),
                ]);
            }
            $items[] = $this->request("Restore from trash ($key)", 'PATCH', "$key/:id/restore", $byId + ['description' => "Token ability `$key:write` or `content:write`, plus the restore permission."]);
            $items[] = $this->request("Delete permanently ($key)", 'DELETE', "$key/:id/force-delete", $byId + [
                'description' => "Only records already in the trash. Their files are deleted too. 409 while other records still use it.\n\nNeeds the force-delete permission.",
            ]);
        }

        $note = $key === 'page-heroes' ? 'Read only here. Change heroes under 6. Back office → Website configuration → Hero sections.' : '';

        return $this->folder($d['label'], $note, $items);
    }

    /* ------------------------------------------------------------------
     | 3. Contact feedback, 4. Volunteering, 5. Shop
     * ----------------------------------------------------------------*/

    private function contactFeedbackFolder(): array
    {
        $public = ['auth' => 'none'];

        return $this->folder('3. Contact feedback', "Messages visitors send from the website's contact page. No token needed.\n\nRead and answer them under Back office: `admin/contact-inquiries`.", [
            $this->request('Allowed subjects', 'GET', 'contact-feedback/subjects', $public + ['description' => 'The values `subject` accepts, for the drop-down on the contact page.']),
            $this->request('Submit contact feedback', 'POST', 'contact-feedback', $public + ['fields' => $this->catalog->formRequest(ContactMessageRequest::class)]),
        ]);
    }

    private function volunteeringFolder(): array
    {
        return $this->folder('4. Volunteering', "Applications from people who want to volunteer. No token needed.\n\nRead and process them under Back office: `admin/volunteer-applications`.", [
            $this->request('Submit a volunteer application', 'POST', 'volunteering/applications', ['auth' => 'none', 'fields' => $this->catalog->formRequest(VolunteerApplicationRequest::class)]),
        ]);
    }

    private function shopFolder(): array
    {
        $order = $this->catalog->formRequest(PlaceOrderRequest::class);
        $quote = $this->catalog->formRequest(QuotationRequest::class);

        $public = ['auth' => 'none'];
        $order['return_url'] = ['required' => false, 'type' => 'string', 'rules' => 'nullable, max:500, on the site\'s frontend_url or one of its domains', 'example' => 'https://shop.example.com/checkout/done'];
        $cart = ['vars' => ['cart' => '{{cart_key}}']] + $public;
        $line = ['vars' => ['cart' => '{{cart_key}}', 'product' => 'p1']] + $public;
        $number = ['vars' => ['number' => '{{order_number}}']] + $public;
        $item = $this->catalog->rules(CartService::itemRules());

        return $this->folder('5. Shop', "Public, rate limited. No token needed.\n\nThe cart, orders and quotations need the Orders / Quotations modules switched on for the site.", [
            $this->folder('Products', 'What the shop pages show. Only active products with a price, never services. Prices already include a running discount. No token needed.', [
                $this->request('List products', 'GET', 'shop/products', $public + ['query' => [
                    ['key' => 'page', 'value' => '1', 'disabled' => true],
                    ['key' => 'per_page', 'value' => '20', 'disabled' => true, 'description' => '1-100'],
                    ['key' => 'search', 'value' => '', 'disabled' => true, 'description' => 'Looks in the name, code and description'],
                    ['key' => 'sort', 'value' => 'price', 'disabled' => true, 'description' => 'One of: '.implode(', ', ShopProducts::SORTS).'. Default: name'],
                    ['key' => 'filter[category]', 'value' => '', 'disabled' => true, 'description' => 'A category slug from GET /shop/categories'],
                    ['key' => 'filter[brand]', 'value' => '', 'disabled' => true, 'description' => 'A brand id from GET /shop/brands'],
                    ['key' => 'filter[min_price]', 'value' => '', 'disabled' => true, 'description' => 'Lowest price'],
                    ['key' => 'filter[max_price]', 'value' => '', 'disabled' => true, 'description' => 'Highest price'],
                    ['key' => 'filter[on_sale]', 'value' => '1', 'disabled' => true, 'description' => 'Only products with a running discount'],
                    ['key' => 'filter[in_stock]', 'value' => '1', 'disabled' => true, 'description' => 'Only products in stock'],
                ], 'description' => 'The shop page. `price` is what the customer pays; `old_price` is the price before a discount, or null.']),
                $this->request('One product', 'GET', 'shop/products/:product', $public + ['vars' => ['product' => 'p1'],
                    'description' => 'The product page: the same fields, plus up to four `related` products from its category.']),
                $this->request('Categories', 'GET', 'shop/categories', $public + ['description' => 'Categories that have products to sell, with how many.']),
                $this->request('Brands', 'GET', 'shop/brands', $public + ['description' => 'Brands that have products to sell, with how many.']),
                $this->request('Whole catalogue in one call', 'GET', 'shop/catalog', $public + [
                    'description' => 'Every category and product, the "popular" row and the payment methods, for a small shop that filters in the browser. For a larger shop use the list above.']),
            ]),
            $this->folder('Cart', "Create a cart once and keep its `key` in the browser (e.g. `localStorage`). Every call answers the whole cart with today's prices, so show what comes back.\n\nA cart nobody touches for ".CartService::KEEP_DAYS.' days is deleted: on a 404, create a new one. No token needed.', [
                $this->request('See the cart', 'GET', 'shop/cart/:cart', $cart + [
                    'description' => "`ready` is true when the cart can be ordered.\n\nA line with `available: false` is no longer sold: it is not counted in the totals, so ask the customer to remove it. `in_stock: false` means there are fewer in stock than asked for; it can still be ordered."]),
                $this->request('Create a cart', 'POST', 'shop/cart', $public + [
                    'fields' => ['items' => ['required' => false, 'type' => 'array', 'rules' => 'nullable, array, max:100', 'example' => []]]
                        + $this->catalog->rules(CartService::itemRules('items.*.')),
                    'json' => ['items' => [['id' => 'p1', 'qty' => 2]]],
                    'description' => 'Empty, or with its first `items`. Saves `cart_key` for the requests below.',
                    'test' => $this->saveFromResponse(['cart_key' => 'body.data.key'], 201)]),
                $this->request('Add a product', 'POST', 'shop/cart/:cart/items', $cart + ['fields' => $item, 'json' => ['id' => 'p1', 'qty' => 1],
                    'description' => 'Adds to the quantity already in the cart.']),
                $this->request('Change a quantity', 'PATCH', 'shop/cart/:cart/items/:product', $line + ['fields' => ['qty' => $item['qty']], 'json' => ['qty' => 3],
                    'description' => 'Sets the quantity. To take the product out, use **Remove a product**.']),
                $this->request('Remove a product', 'DELETE', 'shop/cart/:cart/items/:product', $line),
                $this->request('Empty the cart', 'DELETE', 'shop/cart/:cart', $cart),
            ]),
            $this->folder('Checkout and orders', 'Place the order, take the payment and follow the order. Customers order as guests: there are no customer accounts. No token needed.', [
                $this->request('Checkout choices', 'GET', 'shop/checkout', $public + [
                    'description' => 'What the checkout page offers: `delivery_methods` and `payment_methods` (send the `slug`). `open` is false when online ordering is switched off.']),
                $this->request('Place an order', 'POST', 'shop/orders', $public + ['fields' => $order,
                    'json' => [
                        'cart' => '{{cart_key}}',
                        'customer' => ['firstName' => 'Jane', 'lastName' => 'Doe', 'phone' => '+256700000000', 'email' => 'jane@example.com', 'address' => 'Plot 1, Main Street', 'city' => 'Kampala', 'notes' => ''],
                        'delivery' => 'delivery', 'payment' => 'cash',
                        'return_url' => 'https://shop.example.com/checkout/done',
                    ],
                    'description' => "Send the `cart` key, or `items` without a cart. Prices come from the database, not the client. `address` and `city` are not needed for pickup. The cart is deleted once the order is placed; when placing fails it is kept, to try again.\n\n"
                        .'The answer carries `access_key` (needed to read, pay or cancel the order later) and, for an online payment method, `payment_url`: send the customer there. '
                        ."With `return_url` the customer comes back to `return_url?order=<number>&payment=paid|pending|failed` after paying.\n\n"
                        .'Saves `order_number` and `order_key` for the requests below.',
                    'test' => $this->saveFromResponse(['order_number' => 'body.data.order.number', 'order_key' => 'body.data.access_key'], 201)]),
                $this->request('Order status (customer)', 'GET', 'shop/orders/:number', $number + [
                    'query' => [['key' => 'key', 'value' => '{{order_key}}']],
                    'description' => "The thank-you and order pages. 404 unless `key` is the order's access key.\n\n`status`: ".implode(', ', array_keys(Order::STATUSES)).'. `paymentStatus`: '.implode(', ', array_keys(Order::PAYMENT_STATUSES)).'. Trust `paymentStatus` here, not the `payment` value in the return address.']),
                $this->request('Track an order', 'POST', 'shop/orders/track', $public + [
                    'fields' => $this->catalog->rules(OrderController::trackRules()), 'json' => ['number' => '{{order_number}}', 'email' => 'jane@example.com'],
                    'description' => 'For a customer who no longer has the access key, e.g. on another device. Answers the order and its `access_key`.']),
                $this->request('Pay an order again (customer)', 'POST', 'shop/orders/:number/pay', $number + [
                    'json' => ['key' => '{{order_key}}'],
                    'description' => "Starts a new online payment and returns `payment_url`.\n\n422 when the order is not paid online, 409 when already paid, 410 when cancelled or online payment is off, 502 when the provider fails."]),
                $this->request('Cancel an order (customer)', 'POST', 'shop/orders/:number/cancel', $number + [
                    'json' => ['key' => '{{order_key}}'],
                    'description' => 'Only while the shop has not confirmed it, it is not paid and no online payment is open; 409 otherwise.']),
            ]),
            $this->folder('Quotations', 'For customers who want a price offer instead of ordering. No token needed.', [
                $this->request('Request a quotation', 'POST', 'shop/quotations', $public + ['fields' => $quote]),
            ]),
        ]);
    }

    /* ------------------------------------------------------------------
     | 6. Back office
     * ----------------------------------------------------------------*/

    private function adminFolder(): array
    {
        $sections = [];
        foreach (AdminRegistry::SERVICES as $class) {
            // Website configuration modules (SEO) go in that folder, next to the settings.
            if ($this->section($class) !== 'Configuration') {
                $sections[$this->section($class)][] = $this->adminModule(app($class));
            }
        }

        $reports = [$this->request('Stock reports available', 'GET', 'admin/reports/stock')];
        foreach (array_keys(StockReportService::REPORTS) as $report) {
            $reports[] = $this->request('Report: '.Str::headline($report), 'GET', "admin/reports/stock/$report", ['query' => [
                ['key' => 'branch_id', 'value' => '', 'disabled' => true],
                ['key' => 'parent_category_id', 'value' => '', 'disabled' => true],
                ['key' => 'category_id', 'value' => '', 'disabled' => true],
                ['key' => 'brand_id', 'value' => '', 'disabled' => true],
                ['key' => 'product_id', 'value' => '', 'disabled' => true],
                ['key' => 'date_from', 'value' => now()->startOfMonth()->toDateString(), 'disabled' => true],
                ['key' => 'date_to', 'value' => now()->toDateString(), 'disabled' => true],
            ]]);
        }

        return $this->folder('6. Back office (admin)', "Every request needs a token. Reading needs `<module>:read` or `admin:read`; writing needs `<module>:write` or `admin:write`.\n"
            .'The user also needs the same permission as the admin screen, and the module must be on for the site.',
            array_merge(
                [
                    $this->request('Modules this user may use', 'GET', 'admin/modules'),
                    $this->request('Dashboard', 'GET', 'admin/dashboard', ['description' => "The admin dashboard's cards, charts and lists, built only from the modules this user can reach. Any token of a signed-in user."]),
                    $this->configurationFolder(),
                ],
                collect($sections)->map(fn ($items, $name) => $this->folder($name, '', $items))->values()->all(),
                [$this->folder('Reports', 'Stock reports (Stores module). Ability `reports:read` or `admin:read`.', $reports)],
            ));
    }

    private function configurationFolder(): array
    {
        $settings = app(SettingsService::class);
        $items = [$this->request('Settings groups this user may use', 'GET', 'admin/settings')];
        $items[] = $this->folder('Module switches', "Activate Modules: which sidebar items are on for the site. Admins and Super Admins only; ability `settings:read` / `settings:write`.\n\n"
            .'Keys come from the list. Only what the plan includes is listed.', [
                $this->request('Module switches', 'GET', 'admin/module-switches'),
                $this->request('Switch some on or off', 'PATCH', 'admin/module-switches', ['json' => ['on' => ['products'], 'off' => []],
                    'description' => '`on` / `off`: the keys to change; the others stay as they are. Switching an item on turns on everything under it.']),
                $this->request('Set every switch', 'PUT', 'admin/module-switches', ['json' => ['modules' => ['products', 'orders']],
                    'description' => '`modules`: exactly the keys that are on; every other item is switched off.']),
            ]);

        foreach (SettingsService::GROUPS as $key => $config) {
            $fields = $this->catalog->rules($settings->rules($key));
            foreach ($config['images'] as $image) {
                $fields['remove_'.$image] = ['required' => false, 'type' => 'boolean', 'rules' => 'boolean (clears the stored image)', 'example' => false];
            }
            $files = ApiFieldCatalog::hasFiles($fields);

            $items[] = $this->folder($config['label'], '', [
                $this->request("Show ($key)", 'GET', "admin/settings/$key"),
                $this->request("Update ($key)", $files ? 'POST' : 'PATCH', "admin/settings/$key", [
                    'fields' => $this->optional($fields), 'spoof' => $files,
                    'description' => "Token ability `settings:write`, plus the screen's edit permission.\n\nSend only the fields you change; the others keep their value."
                        .($files ? "\n\nSent as POST with `_method=PATCH` because it carries files." : ''),
                ]),
            ]);
        }

        $heroFields = $this->catalog->rules(app(PageHeroService::class)->heroRules('home'));
        $heroFields['remove_image'] = ['required' => false, 'type' => 'boolean', 'rules' => 'boolean (clears the stored image)', 'example' => false];
        $items[] = $this->folder('Hero sections', 'One per website page. Token ability `page-heroes:write` or `content:write` to change.', [
            $this->request('Every page with its hero', 'GET', 'admin/page-heroes', ['description' => 'Active or not; `hero` is null for a page without one yet.']),
            $this->request('Update a page hero', 'POST', 'admin/page-heroes/:page', [
                'vars' => ['page' => 'home'], 'fields' => $this->optional($heroFields), 'spoof' => true,
                'description' => "Fields you leave out keep their value (PATCH). Use PUT to send the whole form.\n\n"
                    ."`description`, `highlight_words`, the buttons and `image_settings` are for the home page only.\n\nSent as POST with `_method=PATCH` because it carries a file.",
            ]),
        ]);

        foreach (AdminRegistry::SERVICES as $class) {
            if ($this->section($class) === 'Configuration') {
                $items[] = $this->adminModule(app($class));
            }
        }

        return $this->folder('Website configuration', 'Website settings, contact information, footer, background, SEO defaults, mission & vision, hero sections and the SEO details of each page: the same validation as the admin screens.', $items);
    }

    private function adminModule(AdminRecordService $service): array
    {
        $d = $service->describe();
        $key = $d['key'];
        $path = "admin/$key";
        $var = $this->idVariable('admin_'.$key);
        $label = $key === 'seo' ? 'SEO per page' : Str::headline($key);
        $items = [
            $this->request("List $label", 'GET', $path, ['query' => $this->listQuery($d)]),
            $this->request("Show one ($key)", 'GET', "$path/:id", ['vars' => ['id' => '{{'.$var.'}}']]),
        ];

        $write = "Token ability `$key:write` or `admin:write`, plus the user's permission.";
        $fields = in_array('create', $d['actions'], true) ? $this->catalog->admin($service) : [];
        $writes = $this->writeRequests($key, $path, $var, $fields, $write, 'Deletes the record.', $key === 'payments' ? 'body.data.payment.id' : 'body.data.id');
        if ($key === 'payments') {
            $writes[0]['name'] = 'Start a payment (Flutterwave)';
            $writes[0]['request']['description'] = "Records the payment and asks Flutterwave for its payment page. Answers `payment` and `payment_url`: send the payer there.\n\n"
                ."After paying, Flutterwave brings the payer back to the site, which confirms the payment with Flutterwave and, with `return_url` (on the site's `frontend_url` or one of its domains), "
                ."sends them on to `return_url?reference=<reference>&payment=paid|pending|failed|cancelled`.\n\n"
                ."502 when Flutterwave refuses (the attempt is still saved, status `failed`). Super Admin or Admin only; ability `payments:write` or `admin:write`. Saves the new id in `$var`.\n\n"
                .$this->fieldTable($fields);
        }
        foreach (['create' => 0, 'edit' => 1, 'delete' => 2] as $action => $index) {
            if (in_array($action, $d['actions'], true)) {
                $items[] = $writes[$index];
            }
        }
        $byId = ['vars' => ['id' => '{{'.$var.'}}']];
        if (in_array('toggle', $d['actions'], true)) {
            $items[] = $this->request("Switch on / off ($key)", 'PATCH', "$path/:id/toggle", $byId + ['description' => $write.' Needs the edit permission. Flips `is_active`, like the switch on the admin list.']);
        }
        $items = array_merge($items, $this->adminExtras($key, $var));
        if (in_array('duplicate', $d['actions'], true)) {
            $items[] = $this->request("Duplicate ($key)", 'POST', "$path/:id/duplicate", $byId + [
                'description' => "Copies the record as the admin list's copy button does (new name and code; some flags reset).\n\n$write Needs the create permission. Saves the copy's id in `$var`.",
                'test' => $this->saveFromResponse([$var => 'body.data.id'], 201),
            ]);
        }
        if ($d['trash'] ?? false) {
            $items[] = $this->request("Trash ($key)", 'GET', $path, ['query' => [['key' => 'status', 'value' => 'trashed']],
                'description' => 'Deleted records. Needs the trash permission of the admin screen.']);
            $items[] = $this->request("Restore from trash ($key)", 'PATCH', "$path/:id/restore", $byId + ['description' => $write.' Needs the restore permission.']);
            $items[] = $this->request("Delete permanently ($key)", 'DELETE', "$path/:id/force-delete", $byId + [
                'description' => "Only records already in the trash. 409 while other records still use it.\n\n$write Needs the force-delete permission.",
            ]);
        }

        return $this->folder($label, in_array('create', $d['actions'], true) ? '' : 'Read only in the API.', $items);
    }

    /** Module-specific requests beside the usual list / show / write ones. */
    private function adminExtras(string $key, string $var): array
    {
        return match ($key) {
            'products' => [
                $this->request('Export products (CSV)', 'GET', 'admin/products/export', ['description' => "Every product as CSV, the same file the import reads. Needs the product-create permission.\n\n404 while there are no products."]),
                $this->request('Import products (CSV)', 'POST', 'admin/products/import', [
                    'fields' => ['csv_file' => ['required' => true, 'type' => 'file', 'rules' => 'required, file, .csv or .txt, max 10 MB', 'example' => null]],
                    'description' => "Creates or updates products and their variants from the CSV (start from **Export products**). Needs the product-create permission.\n\n"
                        .'Answers the counts created / updated and `notes` for rows that were skipped.']),
            ],
            'volunteer-applications' => [
                $this->request('Download the CV', 'GET', 'admin/volunteer-applications/:id/cv', ['vars' => ['id' => '{{'.$var.'}}'],
                    'description' => "Answers the file (PDF or Word). `has_cv` on the application says whether there is one; 404 when not.\n\n"
                        .'CVs hold personal data, so there is no public address: send the token. Needs the volunteer-application-show permission.']),
            ],
            'projects' => [
                $this->request('Projects analytics dashboard', 'GET', 'admin/projects/dashboard', ['description' => "The Projects analytics dashboard: `overview`, `tasks`, `finance`, `distribution`, 12-month `trends`, `project_managers`, `staff` and short project `lists` (top performing, recent, upcoming deadlines, high risk, over budget, recent deposits).\n\n"
                    .'Permission `projects-dashboard`; ability `projects:read`, `reports:read` or `admin:read`.']),
            ],
            'payments' => [
                $this->request('Check a payment with Flutterwave', 'POST', 'admin/payments/:id/verify', ['vars' => ['id' => '{{'.$var.'}}'],
                    'description' => "Asks Flutterwave for the payment's state (by its reference) and saves it. A payment is only marked `paid` when Flutterwave confirms the reference, the full amount and the currency.\n\n"
                        .'502 when Flutterwave cannot be reached. Ability `payments:write` or `admin:write`.']),
            ],
            'project-tasks' => [
                $this->request('Move a task to another status', 'PATCH', 'admin/project-tasks/:id/status', ['vars' => ['id' => '{{'.$var.'}}'],
                    'json' => ['status_id' => 1],
                    'description' => "The task board: `status_id` from **Project Statuses** (type task). A terminal status marks the task completed.\n\nNeeds the edit permission."]),
            ],
            default => [],
        };
    }

    /** Create, update, delete requests for one module. Create saves the new id in {{$var}}. */
    private function writeRequests(string $key, string $path, string $var, array $fields, string $ability, string $deleteNote, string $idPath = 'body.data.id'): array
    {
        $files = ApiFieldCatalog::hasFiles($fields);
        $byId = ['vars' => ['id' => '{{'.$var.'}}']];

        return [
            $this->request("Create ($key)", 'POST', $path, ['fields' => $fields, 'description' => $ability."\n\nSaves the new id in `$var` for the requests below.",
                'test' => $this->saveFromResponse([$var => $idPath], 201)]),
            $this->request("Update ($key)", $files ? 'POST' : 'PATCH', "$path/:id", $byId + [
                'fields' => $this->optional($fields), 'spoof' => $files,
                'description' => $ability."\n\nSend only the fields you change; the others keep their value."
                    .($files ? "\n\nSent as POST with `_method=PATCH` because it carries files (PHP does not read multipart bodies on PATCH)." : ''),
            ]),
            $this->request("Delete ($key)", 'DELETE', "$path/:id", $byId + ['description' => $ability."\n\n".$deleteNote]),
        ];
    }

    /* ------------------------------------------------------------------
     | Building blocks
     * ----------------------------------------------------------------*/

    private function request(string $name, string $method, string $path, array $o = []): array
    {
        $headers = [['key' => 'Accept', 'value' => 'application/json']];
        $description = $o['description'] ?? '';
        $request = ['method' => $method, 'header' => [], 'url' => $this->url($o['host'] ?? self::SITE, $path, $o['query'] ?? [], $o['vars'] ?? [])];

        if (array_key_exists('json', $o)) {
            // A hand-written example body; `fields` (if any) still documents every field.
            $headers[] = ['key' => 'Content-Type', 'value' => 'application/json'];
            $request['body'] = ['mode' => 'raw', 'raw' => json_encode($o['json'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), 'options' => ['raw' => ['language' => 'json']]];
            $description = trim($description."\n\n".$this->fieldTable($o['fields'] ?? []));
        } elseif (isset($o['fields'])) {
            $fields = $o['fields'];
            $request['body'] = $this->body($fields, $o['spoof'] ?? false);
            if ($request['body']['mode'] === 'raw') {
                $headers[] = ['key' => 'Content-Type', 'value' => 'application/json'];
            }
            $description = trim($description."\n\n".$this->fieldTable($fields));
        }

        if ($description !== '') {
            $request['description'] = $description;
        }
        if (($o['auth'] ?? null) === 'none') {
            $request['auth'] = ['type' => 'noauth'];
        }
        $request['header'] = $headers;

        $item = ['name' => $name, 'request' => $request];
        if (isset($o['test'])) {
            $item['event'] = [$this->script('test', $o['test'])];
        }

        return $item;
    }

    private function body(array $fields, bool $spoof): array
    {
        $values = ApiFieldCatalog::body($fields);

        if (! ApiFieldCatalog::hasFiles($fields)) {
            return ['mode' => 'raw', 'raw' => json_encode((object) $values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), 'options' => ['raw' => ['language' => 'json']]];
        }

        $form = $spoof ? [['key' => '_method', 'value' => 'PATCH', 'type' => 'text']] : [];
        foreach (ApiFieldCatalog::formKeys($values) as $key => $value) {
            $leaf = $this->fieldFor($fields, $key);
            $form[] = ['key' => $key, 'value' => is_bool($value) ? ($value ? '1' : '0') : $value, 'type' => 'text', 'disabled' => ! ($leaf['required'] ?? false),
                'description' => $leaf['rules'] ?? ''];
        }
        foreach ($fields as $name => $field) {
            if ($field['type'] === 'file') {
                $key = str_contains($name, '.*') ? Str::before($name, '.*').'[]' : $name;
                $form[] = ['key' => $key, 'type' => 'file', 'src' => [], 'disabled' => ! $field['required'],
                    'description' => 'File. '.$field['rules']];
            }
        }

        return ['mode' => 'formdata', 'formdata' => $form];
    }

    /** The field definition behind a form-data key such as items[0][qty]. */
    private function fieldFor(array $fields, string $formKey): ?array
    {
        $dotted = preg_replace('/\[(\d+)\]/', '.*', $formKey);
        $dotted = str_replace(['[', ']'], ['.', ''], $dotted);

        return $fields[$dotted] ?? $fields[preg_replace('/\.\*$/', '', $dotted)] ?? null;
    }

    private function fieldTable(array $fields): string
    {
        if ($fields === []) {
            return '';
        }
        $rows = ['| Field | Required | Type | Rules |', '|---|---|---|---|'];
        foreach ($fields as $name => $field) {
            $rows[] = '| `'.$name.'` | '.($field['required'] ? 'yes' : '').' | '.$field['type'].' | '.str_replace('|', ', ', $field['rules']).' |';
        }

        return "**Fields**\n\n".implode("\n", $rows);
    }

    /** The same fields, all optional (partial updates). */
    private function optional(array $fields): array
    {
        return array_map(fn ($f) => ['required' => false] + $f, $fields);
    }

    private function url(string $host, string $path, array $query, array $vars): array
    {
        $enabled = array_filter($query, fn ($q) => empty($q['disabled']));
        $raw = $host.'/'.$path.($enabled ? '?'.http_build_query(array_column($enabled, 'value', 'key')) : '');

        return array_filter([
            'raw' => $raw,
            'host' => [$host],
            'path' => explode('/', $path),
            'query' => $query ?: null,
            'variable' => $vars ? collect($vars)->map(fn ($v, $k) => ['key' => $k, 'value' => $v])->values()->all() : null,
        ]);
    }

    private function listQuery(array $d): array
    {
        $query = [
            ['key' => 'page', 'value' => '1', 'disabled' => true],
            ['key' => 'per_page', 'value' => '20', 'disabled' => true, 'description' => '1-100'],
            ['key' => 'sort', 'value' => '-'.($d['sortable'][0] ?? 'id'), 'disabled' => true,
                'description' => 'One of: '.implode(', ', $d['sortable']).'. Prefix with - for descending.'],
        ];
        if ($d['search']) {
            $query[] = ['key' => 'search', 'value' => '', 'disabled' => true];
        }
        foreach ($d['filters'] as $filter) {
            $query[] = ['key' => "filter[$filter]", 'value' => '', 'disabled' => true];
        }

        return $query;
    }

    private function folder(string $name, string $description, array $items): array
    {
        return array_filter(['name' => $name, 'description' => $description ?: null, 'item' => array_values(array_filter($items))]);
    }

    private function section(string $class): string
    {
        $parts = explode('\\', $class);

        return Str::headline($parts[count($parts) - 2]);
    }

    /** Registers the collection variable that holds a module's last created id. */
    private function idVariable(string $key): string
    {
        $var = str_replace('-', '_', $key).'_id';
        $this->idVariables[$var] = '1';

        return $var;
    }

    /** A test script that saves values from a successful response into collection variables. */
    private function saveFromResponse(array $variables, int $status): string
    {
        $lines = ["pm.test('status $status', () => pm.response.to.have.status($status));", 'if (pm.response.code === '.$status.') {', '    const body = pm.response.json();'];
        foreach ($variables as $variable => $expression) {
            $lines[] = "    pm.collectionVariables.set('$variable', String($expression));";
        }
        $lines[] = '}';

        return implode("\n", $lines);
    }

    private function envelopeTest(): string
    {
        return <<<'JS'
// Every JSON response uses the envelope { success, status_code, message, data?, meta?, errors? }.
const type = pm.response.headers.get('Content-Type') || '';
if (type.includes('application/json')) {
    const body = pm.response.json();
    pm.test('response uses the envelope', () => {
        pm.expect(body).to.have.property('success');
        pm.expect(body.status_code).to.eql(pm.response.code);
    });
}
JS;
    }

    private function script(string $listen, string $code): array
    {
        return ['listen' => $listen, 'script' => ['type' => 'text/javascript', 'exec' => explode("\n", $code)]];
    }

    private function connectionVariables(): array
    {
        return [
            ['key' => 'base_url', 'value' => $this->option('base-url'), 'description' => 'A site API: https://<site>.<platform domain>/api/v1 or https://<custom domain>/api/v1'],
            ['key' => 'email', 'value' => 'admin@example.com'],
            ['key' => 'password', 'value' => ''],
            ['key' => 'token', 'value' => ''],
            ['key' => 'token_id', 'value' => ''],
            ['key' => 'platform_url', 'value' => $this->option('platform-url'), 'description' => 'The platform API on the central domain.'],
            ['key' => 'platform_email', 'value' => 'platform@example.com'],
            ['key' => 'platform_password', 'value' => ''],
            ['key' => 'platform_token', 'value' => ''],
            ['key' => 'tenant_id', 'value' => 'demo', 'description' => 'The site the platform requests act on.'],
            ['key' => 'domain', 'value' => 'www.example.com'],
            ['key' => 'backup', 'value' => ''],
            ['key' => 'platform_token_id', 'value' => ''],
            ['key' => 'signup_id', 'value' => ''],
            ['key' => 'cart_key', 'value' => '', 'description' => 'Saved by "Create a cart".'],
            ['key' => 'order_number', 'value' => '', 'description' => 'Saved by "Place an order".'],
            ['key' => 'order_key', 'value' => '', 'description' => 'The order\'s access key, saved by "Place an order".'],
        ];
    }

    /** Local (Herd) and production environments next to the collection. */
    private function writeEnvironments(string $dir): void
    {
        $environments = [
            'local' => ['Wandie CMS — local (Herd)', $this->option('base-url'), $this->option('platform-url')],
            'production' => ['Wandie CMS — production', 'https://acme.wandiecms.com/api/v1', 'https://wandiecms.com/api/platform/v1'],
        ];

        foreach ($environments as $file => [$name, $base, $platform]) {
            $this->writeJson("$dir/wandie-cms.$file.postman_environment.json", [
                'name' => $name,
                'values' => [
                    ['key' => 'base_url', 'value' => $base, 'type' => 'default', 'enabled' => true],
                    ['key' => 'email', 'value' => '', 'type' => 'default', 'enabled' => true],
                    ['key' => 'password', 'value' => '', 'type' => 'secret', 'enabled' => true],
                    ['key' => 'platform_url', 'value' => $platform, 'type' => 'default', 'enabled' => true],
                    ['key' => 'platform_email', 'value' => '', 'type' => 'default', 'enabled' => true],
                    ['key' => 'platform_password', 'value' => '', 'type' => 'secret', 'enabled' => true],
                    ['key' => 'tenant_id', 'value' => $file === 'local' ? 'demo' : 'acme', 'type' => 'default', 'enabled' => true],
                ],
                '_postman_variable_scope' => 'environment',
            ]);
        }
    }

    private function writeJson(string $file, array $data): void
    {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)."\n");
    }

    private function introduction(): string
    {
        $abilities = implode(', ', array_map(fn ($a) => "`$a`", array_slice(AuthTokenController::abilities(), 0, 8)));

        return <<<MD
Every endpoint of the Wandie CMS platform, generated from the code by `php artisan api:postman`.

There are two APIs:
- **Platform API** (folder 0): on the central domain, for platform admins. Creates and manages sites, domains, backups and the shared geography.
- **Site API** (folders 1-4): on each site's own host (`https://<site>.wandiecms.com/api/v1` or its custom domain). The site is identified from the host, so the same requests work for every site: only `base_url` changes.

**Quick start**
1. Import `wandie-cms.local.postman_environment.json` (or the production one) and select it.
2. Site API: set `base_url`, `email` and `password` (a user of that site), then run **1. Account → Get a token**. The token is saved in `token`.
3. Platform API: set `platform_url`, `platform_email` and `platform_password`, then run **0. Platform → Account → Get a platform token**.
4. **Create** requests save the new id (e.g. `blogs_id`), so Show, Update, Delete, Restore… act on the record you just made.

**Responses** always use one envelope: `{ success, status_code, message, data, meta?, errors? }`. Lists put paging in `meta.pagination`; 422 responses list problems per field in `errors`. A collection-level test checks the envelope on every response.

**Who saved it**: records carry `created_by` and `updated_by` as `{ "id": 1, "name": "Jane Doe" }`, or null when no signed-in user saved them (e.g. a public form).

**Lists** accept `page`, `per_page` (max 100), `sort` (`-column` for descending), `search` and `filter[name]` (see the unticked query parameters).

**Token abilities** limit what a token may do ({$abilities}, …). See **Get a token**.

**Status codes**: 401 no / wrong token (a token only works on the site, or platform, that issued it) · 403 site suspended, missing ability or permission, plan limit · 404 unknown site, record or switched-off module · 405 action not offered · 409 still in use · 422 validation · 429 rate limit.

Full guide: `documentation/WANDIE_CMS_API_GUIDE.md`.
MD;
    }
}
