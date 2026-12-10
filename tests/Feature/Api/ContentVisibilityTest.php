<?php

namespace Tests\Feature\Api;

use App\Models\Announcement;
use App\Models\Goal;
use Tests\TenancyTestCase;

class ContentVisibilityTest extends TenancyTestCase
{
    public function test_inactive_records_are_hidden_from_visitors(): void
    {
        [$on, $off] = $this->inTenant('alpha', fn () => [
            Goal::create(['title' => 'Visible '.uniqid(), 'is_active' => true])->id,
            Goal::create(['title' => 'Hidden '.uniqid(), 'is_active' => false])->id,
        ]);

        try {
            $ids = collect($this->api()->getJson($this->url('alpha', 'api/v1/goals?per_page=100'))->assertOk()->json('data'))->pluck('id');
            $this->assertContains($on, $ids);
            $this->assertNotContains($off, $ids);

            $this->api()->getJson($this->url('alpha', "api/v1/goals/$off"))->assertNotFound();
        } finally {
            $this->inTenant('alpha', fn () => Goal::withTrashed()->whereKey([$on, $off])->forceDelete());
        }
    }

    public function test_future_and_expired_announcements_are_hidden(): void
    {
        $ids = $this->inTenant('alpha', fn () => [
            'now' => Announcement::create(['title' => 'Now', 'content' => 'x', 'is_active' => true])->id,
            'future' => Announcement::create(['title' => 'Later', 'content' => 'x', 'is_active' => true, 'publish_at' => now()->addDay()])->id,
            'expired' => Announcement::create(['title' => 'Old', 'content' => 'x', 'is_active' => true, 'expires_at' => now()->subDay()])->id,
        ]);

        try {
            $listed = collect($this->api()->getJson($this->url('alpha', 'api/v1/announcements?per_page=100'))->assertOk()->json('data'))->pluck('id');
            $this->assertContains($ids['now'], $listed);
            $this->assertNotContains($ids['future'], $listed);
            $this->assertNotContains($ids['expired'], $listed);
        } finally {
            $this->inTenant('alpha', fn () => Announcement::withTrashed()->whereKey(array_values($ids))->forceDelete());
        }
    }

    public function test_lists_are_paginated_and_unknown_records_are_404(): void
    {
        $this->api()->getJson($this->url('alpha', 'api/v1/goals?per_page=1'))
            ->assertOk()
            ->assertJsonPath('meta.pagination.per_page', 1);

        $this->api()->getJson($this->url('alpha', 'api/v1/goals/999999'))->assertNotFound();
    }
}
