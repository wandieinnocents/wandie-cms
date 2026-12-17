<?php

namespace Tests\Feature\Api;

use App\Services\Api\Docs\ApiDocs;
use App\Services\Api\Docs\ApiResponseExamples;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TenancyTestCase;

/** The client's API Docs pages (Super Admin > API Docs). */
class ApiDocsPageTest extends TenancyTestCase
{
    public function test_a_super_admin_finds_the_docs_in_the_menu_and_opens_every_page(): void
    {
        $admin = $this->tenantUser('alpha', 'Super Admin');

        $this->actingAs($admin)->get($this->url('alpha', 'admin/menu/super-admin'))
            ->assertOk()->assertSeeInOrder(['API Access &amp; Tokens', 'API Docs'], false);
        $this->actingAs($admin)->get($this->url('alpha', 'admin/api-docs'))
            ->assertOk()->assertSee('alpha.'.self::BASE.'/api/v1', false);

        foreach (array_keys(app(ApiDocs::class)->pages()) as $slug) {
            $response = $this->actingAs($admin)->get($this->url('alpha', 'admin/api-docs/'.$slug));
            $this->assertSame(200, $response->status(), "$slug: ".$response->exception?->getMessage());
            $response->assertDontSee('{{')->assertDontSee('Saves the new id');
        }
        $this->actingAs($admin)->get($this->url('alpha', 'admin/api-docs/nothing'))->assertNotFound();
    }

    public function test_only_a_super_admin_opens_the_docs(): void
    {
        $admin = $this->tenantUser('alpha', 'Admin');

        $this->actingAs($admin)->get($this->url('alpha', 'admin/api-docs'))->assertForbidden();
        $this->actingAs($admin)->get($this->url('alpha', 'admin/api-docs/blogs'))->assertForbidden();
    }

    /** Fails when the API changed and `php artisan api:postman` was not run. */
    public function test_the_docs_list_every_site_api_endpoint_and_no_platform_one(): void
    {
        $documented = [];
        foreach (app(ApiDocs::class)->pages() as $page) {
            foreach ($page['endpoints'] as $endpoint) {
                $this->assertStringNotContainsString('platform', $endpoint['path']);
                $request = Request::create($this->url('alpha', 'api/v1/'.ApiDocs::examplePath($endpoint)), $endpoint['method']);
                $documented[Route::getRoutes()->match($request)->getName()] = true;
            }
        }

        // Modules register all shared routes; the ones a module does not offer (405) are not documented.
        $optional = '/\.(store|update|destroy|toggle|duplicate|restore|force-delete|show)$/';
        $missing = collect(Route::getRoutes()->getRoutesByName())->keys()
            ->filter(fn ($name) => str_starts_with($name, 'api.v1.') && ! isset($documented[$name]) && ! preg_match($optional, $name));

        $this->assertSame([], $missing->values()->all(), 'Run: php artisan api:postman');
    }

    /** The sampled responses have the same keys as the real API's. */
    public function test_example_responses_match_the_real_api(): void
    {
        $admin = $this->tenantUser('alpha', 'Super Admin');
        $token = $this->token('alpha', $admin);
        $base = $this->url('alpha', 'api/v1');
        $page = app(ApiDocs::class)->page('faq-categories');

        $created = $this->api($token)->postJson("$base/faq-categories", ['name' => 'Docs check', 'slug' => 'docs-check-'.uniqid(), 'icon' => 'star'])->assertCreated();
        $real = $this->api()->getJson("$base/faq-categories/".$created->json('data.id'))->json();
        $this->api($token)->deleteJson("$base/faq-categories/".$created->json('data.id'))->assertOk();
        $me = $this->api($token)->getJson("$base/me")->json();

        [$example, $exampleMe] = $this->inTenant('alpha', function () use ($page, $base) {
            $examples = app(ApiResponseExamples::class);
            $account = app(ApiDocs::class)->page('account-tokens');
            $find = fn (array $page, string $path) => collect($page['endpoints'])->first(fn ($e) => $e['method'] === 'GET' && $e['path'] === $path);

            return [$examples->success($find($page, 'faq-categories/:key'), $page, $base)['body'], $examples->success($find($account, 'me'), $account, $base)['body']];
        });

        $this->assertEqualsCanonicalizing(array_keys($real['data']), array_keys($example['data']));
        $this->assertSame(['id' => 1, 'name' => 'Jane Doe'], $example['data']['created_by']);
        $this->assertEqualsCanonicalizing(array_keys($me['data']), array_keys($exampleMe['data']));
    }

    /** Every endpoint that is not read live from the site has an example. */
    public function test_every_sampled_endpoint_has_an_example_response(): void
    {
        $this->actingAs($this->tenantUser('alpha', 'Super Admin'));
        $base = $this->url('alpha', 'api/v1');

        $empty = $this->inTenant('alpha', function () use ($base) {
            $examples = app(ApiResponseExamples::class);
            $empty = [];
            foreach (app(ApiDocs::class)->pages() as $page) {
                foreach ($page['endpoints'] as $endpoint) {
                    $answer = $examples->success($endpoint, $page, $base);
                    if ($answer['body'] === null && ! $answer['from_site']) {
                        $empty[] = $endpoint['method'].' '.$endpoint['path'];
                    }
                }
            }

            return $empty;
        });

        $this->assertSame([], $empty);
    }
}
