<?php

namespace App\Jobs;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;

/**
 * Tells a tenant's front-end that content changed, so it can rebuild or clear
 * its cache. Runs in the tenant's context (QueueTenancyBootstrapper).
 *
 *   POST <webhook_url>
 *   X-Wandie-Event: content.updated
 *   X-Wandie-Signature: sha256=<HMAC-SHA256 of the raw body with the webhook secret>
 *   { "event": "content.updated", "tenant": "acme", "type": "blogs", "action": "updated",
 *     "id": 12, "slug": "hello-world", "occurred_at": "..." }
 */
class SendContentWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries;

    public function __construct(public array $payload)
    {
        $this->tries = (int) config('platform.webhooks.tries', 3);
    }

    public function backoff(): array
    {
        return [10, 60, 300];
    }

    public function handle(): void
    {
        $tenant = tenant();
        if (! $tenant instanceof Tenant || ! $tenant->webhook_url) {
            return;
        }

        $body = json_encode($this->payload, JSON_UNESCAPED_SLASHES);

        Http::timeout((int) config('platform.webhooks.timeout', 10))
            ->withHeaders([
                'X-Wandie-Event' => $this->payload['event'],
                'X-Wandie-Signature' => 'sha256='.hash_hmac('sha256', $body, (string) $tenant->webhook_secret),
                'User-Agent' => 'WandieCMS-Webhook/1.0',
            ])
            ->withBody($body, 'application/json')
            ->post($tenant->webhook_url)
            ->throw();
    }
}
