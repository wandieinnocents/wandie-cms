<?php

namespace Tests\Feature\Api;

use App\Models\ContactInquiry;
use App\Services\Api\Docs\ApiDocs;
use Tests\TenancyTestCase;

/** Contact feedback and volunteering: each has its own address and docs page. */
class VisitorSubmissionsApiTest extends TenancyTestCase
{
    public function test_contact_feedback_is_submitted_under_its_own_address(): void
    {
        $name = 'Visitor '.uniqid();
        $subject = $this->api()->getJson($this->url('alpha', 'api/v1/contact-feedback/subjects'))->assertOk()->json('data.subjects.0');

        $this->api()->postJson($this->url('alpha', 'api/v1/contact-feedback'), [
            'name' => $name, 'phone' => '+256700000000', 'subject' => $subject, 'message' => 'Hello',
        ])->assertCreated();

        $saved = $this->inTenant('alpha', fn () => ContactInquiry::where('name', $name)->get()->each->forceDelete()->count());
        $this->assertSame(1, $saved);
    }

    public function test_volunteer_applications_are_submitted_under_volunteering(): void
    {
        $this->api()->postJson($this->url('alpha', 'api/v1/volunteering/applications'), [])
            ->assertStatus(422)->assertJsonValidationErrors(['full_name']);
    }

    public function test_the_docs_keep_the_shop_apart_and_have_no_forms(): void
    {
        $pages = app(ApiDocs::class)->pages();

        $this->assertArrayNotHasKey('forms', $pages);
        foreach ($pages as $page) {
            foreach ($page['endpoints'] as $endpoint) {
                $this->assertStringStartsNotWith('forms', $endpoint['path']);
                $this->assertSame($page['group'] === 'Shop', str_starts_with($endpoint['path'], 'shop/'), $endpoint['path']);
            }
        }
        $this->assertSame(['contact-feedback/subjects', 'contact-feedback'], array_column($pages['contact-feedback']['endpoints'], 'path'));
        $this->assertSame(['volunteering/applications'], array_column($pages['volunteering']['endpoints'], 'path'));
    }
}
