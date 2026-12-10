<?php

namespace App\Observers;

use App\Jobs\SendContentWebhook;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SeoMeta;
use App\Models\Tenant;
use App\Models\WebsiteSetting;
use App\Services\Website\Content\ContentRegistry;
use Illuminate\Database\Eloquent\Model;

/**
 * Watches every model the content API serves (plus website settings and
 * products) and queues a webhook to the tenant's front-end when one changes,
 * whether the change came from the admin, the API or a command.
 */
class ContentWebhookObserver
{
    /** Extra models: class => type name in the webhook. */
    public const EXTRA = [
        WebsiteSetting::class => 'site',
        Product::class => 'shop',
        ProductCategory::class => 'shop',
        SeoMeta::class => 'seo',
    ];

    /** @return array<class-string, string> model class => type */
    public static function models(): array
    {
        return ContentRegistry::models() + self::EXTRA;
    }

    public function saved(Model $model): void
    {
        $this->send($model, $model->wasRecentlyCreated ? 'created' : 'updated');
    }

    public function deleted(Model $model): void
    {
        $this->send($model, 'deleted');
    }

    public function restored(Model $model): void
    {
        $this->send($model, 'restored');
    }

    private function send(Model $model, string $action): void
    {
        $tenant = tenancy()->initialized ? tenant() : null;
        if (! $tenant instanceof Tenant || ! $tenant->webhook_url) {
            return;
        }

        SendContentWebhook::dispatch([
            'event' => 'content.'.$action,
            'tenant' => $tenant->getTenantKey(),
            'type' => self::models()[get_class($model)] ?? class_basename($model),
            'action' => $action,
            'id' => $model->getKey(),
            'slug' => $model->getAttribute('slug'),
            'occurred_at' => now()->toIso8601String(),
        ])->afterCommit();
    }
}
