<?php

namespace App\Services\Platform;

use App\Models\CentralUser;
use App\Models\PlatformAuditLog;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * The platform console's dashboard: figures, charts and lists across every client
 * site (central database only; usage figures come from the hourly tenants:usage run).
 * Charts use the same shapes as the tenant admin dashboard (line/column: labels +
 * series; donut/pie: labels + values + colors; hbar: labels + values).
 */
class PlatformDashboardService
{
    /** Chart colours, shared with the tenant admin dashboard's palette. */
    private const PALETTE = ['#0e2e50', '#00c194', '#3b82c4', '#e8890c', '#764ba2', '#d9475b', '#1aa6b7', '#8a8984'];

    public function __construct(private PlanLimits $limits) {}

    public function build(): array
    {
        $tenants = Tenant::query()->with('domains')->get();
        $signups = PlatformSignup::query()->get(['id', 'status', 'created_at']);

        return [
            'cards' => $this->cards($tenants, $signups),
            'usageCards' => $this->usageCards($tenants),
            'adminCards' => $this->adminCards(),
            'charts' => $this->charts($tenants, $signups),
            'awaiting' => PlatformSignup::where('status', PlatformSignup::AWAITING_APPROVAL)->orderBy('id')->take(6)->get(),
            'recentTenants' => $tenants->sortByDesc('created_at')->take(6)->values(),
            'attention' => $this->attention($tenants),
            'activity' => PlatformAuditLog::query()->orderByDesc('id')->take(8)->get(),
        ];
    }

    private function cards(Collection $tenants, Collection $signups): array
    {
        $active = $tenants->filter->isActive()->count();
        $thisMonth = $tenants->filter(fn ($t) => $t->created_at && $t->created_at->isSameMonth(now()))->count();

        return [
            ['label' => 'Client sites', 'value' => $tenants->count(), 'icon' => 'globe', 'tone' => 'navy', 'route' => route('platform.tenants.index'), 'note' => $thisMonth.' new this month'],
            ['label' => 'Active', 'value' => $active, 'icon' => 'check-circle', 'tone' => 'teal', 'route' => route('platform.tenants.index', ['status' => 'active']), 'note' => ($tenants->count() - $active).' suspended'],
            ['label' => 'Awaiting approval', 'value' => $signups->where('status', PlatformSignup::AWAITING_APPROVAL)->count(), 'icon' => 'user-check', 'tone' => 'warning', 'route' => route('platform.signups.index'), 'note' => 'Self-service sign-ups'],
            ['label' => 'Custom domains', 'value' => $tenants->sum(fn ($t) => $t->domains->filter(fn ($d) => str_contains($d->domain, '.'))->count()), 'icon' => 'link', 'tone' => 'info',
                'route' => route('platform.tenants.index'), 'note' => $tenants->sum(fn ($t) => count($t->pending_domains ?? [])).' waiting for DNS'],
        ];
    }

    private function usageCards(Collection $tenants): array
    {
        $usage = fn (string $key) => $tenants->sum(fn ($t) => (int) ($t->usage[$key] ?? 0));
        $bytes = $usage('storage_bytes');

        return [
            ['label' => 'Users across sites', 'value' => number_format($usage('users')), 'icon' => 'users', 'tone' => 'info'],
            ['label' => 'Storage used', 'value' => $this->size($bytes), 'icon' => 'hard-drive', 'tone' => 'purple'],
            ['label' => 'API tokens', 'value' => number_format($usage('api_tokens')), 'icon' => 'key', 'tone' => 'danger'],
        ];
    }

    /** How the platform team is running the console: admins, actions and sign-up reviews. */
    private function adminCards(): array
    {
        $since = now()->subDays(30);
        $admins = CentralUser::query()->get(['id', 'is_active']);
        $actions = PlatformAuditLog::query()->where('created_at', '>=', $since)->whereIn('via', ['console', 'api'])->get(['central_user_id', 'via']);
        $reviewed = PlatformSignup::query()->whereNotNull('reviewed_at')->where('reviewed_at', '>=', $since)->get(['status', 'created_at', 'reviewed_at']);
        $rejected = $reviewed->where('status', PlatformSignup::REJECTED)->count();
        $hours = $reviewed->avg(fn ($s) => $s->created_at ? $s->created_at->diffInMinutes($s->reviewed_at) / 60 : 0);

        return [
            ['label' => 'Platform admins', 'value' => number_format($admins->where('is_active', true)->count()), 'icon' => 'shield', 'tone' => 'navy',
                'note' => $admins->where('is_active', false)->count().' disabled'],
            ['label' => 'Admin actions (30 days)', 'value' => number_format($actions->count()), 'icon' => 'activity', 'tone' => 'teal',
                'note' => $actions->where('via', 'console')->count().' console · '.$actions->where('via', 'api')->count().' API'],
            ['label' => 'Active admins (30 days)', 'value' => number_format($actions->pluck('central_user_id')->filter()->unique()->count()), 'icon' => 'user-check', 'tone' => 'cyan',
                'note' => 'Made at least one change'],
            ['label' => 'Sign-ups reviewed (30 days)', 'value' => number_format($reviewed->count()), 'icon' => 'clipboard', 'tone' => 'warning',
                'note' => ($reviewed->count() - $rejected).' approved · '.$rejected.' rejected'],
            ['label' => 'Average review time', 'value' => $reviewed->isEmpty() ? '—' : ($hours < 1 ? round($hours * 60).' min' : round($hours, 1).' h'), 'icon' => 'clock', 'tone' => 'slate',
                'note' => 'From request to decision'],
        ];
    }

    private function charts(Collection $tenants, Collection $signups): array
    {
        $months = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $perMonth = fn (Collection $rows) => $months->map(fn (Carbon $m) => $rows->filter(fn ($r) => $r->created_at && $r->created_at->isSameMonth($m))->count())->all();

        $charts = [
            'growth' => [
                'type' => 'column',
                'title' => 'Growth',
                'subtitle' => 'New sites and sign-up requests, last 12 months',
                'labels' => $months->map->format('M Y')->all(),
                'series' => [
                    ['name' => 'New sites', 'data' => $perMonth($tenants), 'color' => '#0e2e50'],
                    ['name' => 'Sign-up requests', 'data' => $perMonth($signups), 'color' => '#00c194'],
                ],
            ],
        ];

        $byStatus = $signups->groupBy(fn ($s) => ucfirst(str_replace('_', ' ', $s->status)))->map->count()->sortDesc();
        if ($byStatus->isNotEmpty()) {
            $charts['signups'] = $this->round('donut', 'Sign-up outcomes', 'Every self-service request so far', $byStatus);
        }

        $activity = PlatformAuditLog::query()->where('created_at', '>=', now()->subDays(13)->startOfDay())->get(['created_at']);
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $charts['activity'] = [
            'type' => 'line',
            'title' => 'Platform activity',
            'subtitle' => 'Console, API and sign-up events, last 14 days',
            'labels' => $days->map->format('j M')->all(),
            'series' => [['name' => 'Events', 'data' => $days->map(fn ($d) => $activity->filter(fn ($a) => $a->created_at->isSameDay($d))->count())->all(), 'color' => '#3b82c4']],
        ];

        $storage = $tenants->mapWithKeys(fn ($t) => [$t->name => round(((int) ($t->usage['storage_bytes'] ?? 0)) / 1048576, 1)])->filter()->sortDesc()->take(8);
        if ($storage->isNotEmpty()) {
            $charts['storage'] = ['type' => 'hbar', 'title' => 'Largest sites', 'subtitle' => 'Storage used (MB)', 'series' => 'MB', 'labels' => $storage->keys()->all(), 'values' => $storage->values()->all()];
        }

        $users = $tenants->mapWithKeys(fn ($t) => [$t->name => (int) ($t->usage['users'] ?? 0)])->filter()->sortDesc()->take(8);
        if ($users->isNotEmpty()) {
            $charts['users'] = ['type' => 'hbar', 'title' => 'Most users', 'subtitle' => 'Admin accounts per site', 'series' => 'Users', 'labels' => $users->keys()->all(), 'values' => $users->values()->all()];
        }

        return $charts;
    }

    /** Sites that need a look: suspended, near a plan limit, or with a domain waiting for DNS. */
    private function attention(Collection $tenants): Collection
    {
        return $tenants->map(function (Tenant $tenant) {
            $issues = [];
            if (! $tenant->isActive()) {
                $issues[] = ['Suspended', 'secondary'];
            }
            if (! empty($tenant->pending_domains)) {
                $issues[] = ['Domain waiting for DNS', 'info'];
            }

            return $issues ? ['tenant' => $tenant, 'issues' => $issues] : null;
        })->filter()->take(6)->values();
    }

    private function round(string $type, string $title, string $subtitle, Collection $counts): array
    {
        return [
            'type' => $type,
            'title' => $title,
            'subtitle' => $subtitle,
            'labels' => $counts->keys()->all(),
            'values' => $counts->values()->all(),
            'colors' => array_slice(array_merge(self::PALETTE, self::PALETTE), 0, $counts->count()),
        ];
    }

    private function size(int $bytes): string
    {
        return match (true) {
            $bytes >= 1073741824 => number_format($bytes / 1073741824, 1).' GB',
            $bytes >= 1048576 => number_format($bytes / 1048576, 1).' MB',
            default => number_format($bytes / 1024).' KB',
        };
    }
}
