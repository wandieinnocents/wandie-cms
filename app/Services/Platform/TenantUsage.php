<?php

namespace App\Services\Platform;

use App\Models\Tenant;
use App\Services\Website\Content\ContentRegistry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Usage figures per tenant for the platform dashboard (roadmap phase 4.5).
 * Collected by `php artisan tenants:usage` (scheduled hourly) and kept in the
 * tenant's `usage` data, so the dashboard does not open every tenant database.
 */
class TenantUsage
{
    public function __construct(private PlanLimits $limits) {}

    public function collect(Tenant $tenant): array
    {
        $figures = $tenant->run(function () {
            $content = 0;
            foreach (array_keys(ContentRegistry::models()) as $model) {
                $table = (new $model)->getTable();
                if (Schema::hasTable($table)) {
                    $query = DB::table($table);
                    if (Schema::hasColumn($table, 'deleted_at')) {
                        $query->whereNull('deleted_at');
                    }
                    $content += $query->count();
                }
            }

            $count = fn (string $table) => Schema::hasTable($table) ? DB::table($table)->count() : 0;

            return [
                'users' => $count('users'),
                'content_records' => $content,
                'orders' => $count('orders'),
                'api_tokens' => $count('personal_access_tokens'),
                'last_content_change_at' => $this->lastChange(),
            ];
        });

        $usage = $figures + [
            'storage_bytes' => $this->limits->storageUsed($tenant, fresh: true),
            'collected_at' => now()->toIso8601String(),
        ];

        $tenant->usage = $usage;
        $tenant->save();

        return $usage;
    }

    private function lastChange(): ?string
    {
        $latest = null;
        foreach (array_keys(ContentRegistry::models()) as $model) {
            $table = (new $model)->getTable();
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'updated_at')) {
                $value = DB::table($table)->max('updated_at');
                $latest = $value && (! $latest || $value > $latest) ? $value : $latest;
            }
        }

        return $latest;
    }
}
