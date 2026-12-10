<?php

namespace Tests\Feature\Platform;

use App\Models\Goal;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TenancyTestCase;

class ContentWebhookTest extends TenancyTestCase
{
    public function test_a_content_change_sends_a_signed_webhook(): void
    {
        Http::fake();
        $tenant = $this->tenant('alpha');
        $tenant->webhook_url = 'https://frontend.example/hooks/cms';
        $tenant->webhook_secret = 'test-secret';
        $tenant->save();

        try {
            $id = $this->inTenant('alpha', fn () => Goal::create(['title' => 'Hooked', 'is_active' => true])->id);

            Http::assertSent(function (Request $request) use ($id) {
                $payload = json_decode($request->body(), true);

                return $request->url() === 'https://frontend.example/hooks/cms'
                    && $request->header('X-Wandie-Signature')[0] === 'sha256='.hash_hmac('sha256', $request->body(), 'test-secret')
                    && $payload['type'] === 'goals'
                    && $payload['action'] === 'created'
                    && $payload['id'] === $id
                    && $payload['tenant'] === 'alpha';
            });
        } finally {
            $tenant->webhook_url = null;
            $tenant->save();
            $this->inTenant('alpha', fn () => Goal::where('title', 'Hooked')->forceDelete());
        }
    }

    public function test_no_webhook_is_sent_without_a_url(): void
    {
        Http::fake();

        $this->inTenant('beta', fn () => Goal::create(['title' => 'Quiet', 'is_active' => true])->forceDelete());

        Http::assertNothingSent();
    }
}
