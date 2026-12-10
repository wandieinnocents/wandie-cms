<?php

namespace Tests\Feature\Api;

use App\Models\Goal;
use Tests\TenancyTestCase;

class ContentManagementApiTest extends TenancyTestCase
{
    private function goal(bool $active): Goal
    {
        return $this->inTenant('alpha', fn () => Goal::create(['title' => 'Managed '.uniqid(), 'is_active' => $active]));
    }

    private function cleanup(Goal $goal): void
    {
        $this->inTenant('alpha', fn () => Goal::withTrashed()->whereKey($goal->id)->forceDelete());
    }

    public function test_visitors_cannot_ask_for_unpublished_records(): void
    {
        $this->api()->getJson($this->url('alpha', 'api/v1/goals?status=all'))->assertUnauthorized();
    }

    public function test_editors_see_inactive_records_with_a_status(): void
    {
        $goal = $this->goal(false);
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['goals:read']);

        try {
            $public = collect($this->api()->getJson($this->url('alpha', 'api/v1/goals?per_page=100'))->json('data'))->pluck('id');
            $this->assertNotContains($goal->id, $public);

            $inactive = collect($this->api($token)->getJson($this->url('alpha', 'api/v1/goals?status=inactive&per_page=100'))
                ->assertOk()->json('data'))->pluck('id');
            $this->assertContains($goal->id, $inactive);

            $this->api($token)->getJson($this->url('alpha', "api/v1/goals/{$goal->id}?status=all"))->assertOk();
            $this->api()->getJson($this->url('alpha', "api/v1/goals/{$goal->id}"))->assertNotFound();
            $this->api($token)->getJson($this->url('alpha', 'api/v1/goals?status=bogus'))->assertStatus(422);
        } finally {
            $this->cleanup($goal);
        }
    }

    public function test_the_user_needs_the_list_permission_to_see_drafts(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha'), ['goals:read']);

        $this->api($token)->getJson($this->url('alpha', 'api/v1/goals?status=all'))->assertForbidden();
    }

    public function test_trash_restore_toggle_and_permanent_delete(): void
    {
        $goal = $this->goal(true);
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['content:write']);

        try {
            $this->api($token)->patchJson($this->url('alpha', "api/v1/goals/{$goal->id}/toggle"))
                ->assertOk()->assertJsonPath('data.is_active', false);

            $this->api($token)->deleteJson($this->url('alpha', "api/v1/goals/{$goal->id}"))->assertOk();
            $trashed = collect($this->api($token)->getJson($this->url('alpha', 'api/v1/goals?status=trashed&per_page=100'))->json('data'))->pluck('id');
            $this->assertContains($goal->id, $trashed);

            $this->api($token)->patchJson($this->url('alpha', "api/v1/goals/{$goal->id}/restore"))
                ->assertOk()->assertJsonPath('data.id', $goal->id);

            // Only trashed records can be deleted for good.
            $this->api($token)->deleteJson($this->url('alpha', "api/v1/goals/{$goal->id}/force-delete"))->assertNotFound();

            $this->api($token)->deleteJson($this->url('alpha', "api/v1/goals/{$goal->id}"))->assertOk();
            $this->api($token)->deleteJson($this->url('alpha', "api/v1/goals/{$goal->id}/force-delete"))->assertOk();
            $this->assertFalse($this->inTenant('alpha', fn () => Goal::withTrashed()->whereKey($goal->id)->exists()));
        } finally {
            $this->cleanup($goal);
        }
    }

    public function test_restore_needs_the_restore_permission(): void
    {
        $goal = $this->goal(true);
        $this->inTenant('alpha', fn () => Goal::whereKey($goal->id)->delete());
        $token = $this->token('alpha', $this->tenantUser('alpha', null, ['goal-list']), ['content:write']);

        try {
            $this->api($token)->patchJson($this->url('alpha', "api/v1/goals/{$goal->id}/restore"))->assertForbidden();
        } finally {
            $this->cleanup($goal);
        }
    }
}
