<?php

namespace App\Services\Platform;

use App\Models\CentralUser;
use App\Models\PlatformAuditLog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * The platform activity log: who created, changed, suspended, deleted or restored
 * which site, from the console, the platform API or a background job. Only the
 * action and its route parameters are kept, never request bodies (no passwords).
 */
class PlatformAudit
{
    public function record(string $action, ?string $tenantId = null, array $details = [], ?CentralUser $user = null, string $via = 'system', ?string $ip = null, ?string $actor = null): void
    {
        try {
            PlatformAuditLog::create([
                'central_user_id' => $user?->getKey(),
                'actor' => $actor ?? $user?->email ?? 'system',
                'via' => $via,
                'action' => $action,
                'tenant_id' => $tenantId,
                'details' => $details ?: null,
                'ip_address' => $ip,
            ]);
        } catch (\Throwable $e) {
            // The log must never break the action it records.
            Log::warning('Platform audit log failed: '.$e->getMessage());
        }
    }

    /** Records a successful console / platform API request from its route. */
    public function recordRequest(Request $request, string $via): void
    {
        $route = $request->route();
        $name = (string) $route?->getName();
        // "platform.tenants.suspend", "api.platform.alias1.tenants.suspend" => "tenants.suspend"
        $action = preg_replace('/^(api\.)?platform\.(alias\d+\.)?/', '', $name) ?: $request->method().' '.$request->path();

        $params = collect($route?->parameters() ?? [])
            ->map(fn ($value) => is_object($value) && method_exists($value, 'getKey') ? $value->getKey() : $value)
            ->filter(fn ($value) => is_scalar($value))
            ->all();
        $tenantId = isset($params['tenant']) ? (string) $params['tenant'] : null;
        unset($params['tenant']);

        // Creating a site: the new id is in the body, not the route.
        if ($tenantId === null && $action === 'tenants.store') {
            $tenantId = $request->input('subdomain') ? (string) $request->input('subdomain') : null;
        }

        $user = $request->user();

        $this->record($action, $tenantId, $params, $user instanceof CentralUser ? $user : null, $via, $request->ip());
    }

    public function paginate(array $filters, int $perPage = 50): LengthAwarePaginator
    {
        return PlatformAuditLog::query()
            ->when($filters['tenant'] ?? null, fn ($q, $v) => $q->where('tenant_id', $v))
            ->when($filters['action'] ?? null, fn ($q, $v) => $q->where('action', 'like', $v.'%'))
            ->when($filters['user'] ?? null, fn ($q, $v) => $q->where('central_user_id', $v))
            ->when($filters['via'] ?? null, fn ($q, $v) => $q->where('via', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->where('created_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->where('created_at', '<', Carbon::parse($v)->addDay()))
            ->orderByDesc('id')
            ->paginate(min(max($perPage, 1), 200));
    }

    public function present(PlatformAuditLog $log): array
    {
        return [
            'id' => $log->id,
            'at' => $log->created_at?->toIso8601String(),
            'action' => $log->action,
            'tenant_id' => $log->tenant_id,
            'details' => $log->details ?? (object) [],
            'via' => $log->via,
            'actor' => $log->actor,
            'user_id' => $log->central_user_id,
            'ip_address' => $log->ip_address,
        ];
    }
}
