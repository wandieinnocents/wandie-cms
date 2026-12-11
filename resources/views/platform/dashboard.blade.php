@extends('platform.layout')

@section('title', 'Dashboard')
@section('subtitle', 'Every client site at a glance')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $name = auth('platform')->user()?->name;
    @endphp

    <div class="pf-page-head">
        <div>
            <div class="pf-eyebrow">Platform overview</div>
            <h1>{{ $greeting }}{{ $name ? ', '.\Illuminate\Support\Str::before($name, ' ') : '' }}</h1>
            <p>Here is how your client sites are doing today, {{ now()->format('l j F Y') }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('platform.signups.index') }}" class="btn btn-outline-secondary"><i data-feather="user-check"></i> Review requests</a>
            <a href="{{ route('platform.tenants.create') }}" class="btn btn-pf"><i data-feather="plus"></i> New site</a>
        </div>
    </div>

    <div class="row g-3">
        @foreach ($cards as $card)
            <div class="col-sm-6 col-xl-3">
                <a href="{{ $card['route'] }}" class="metric-link" aria-label="{{ $card['label'] }}: {{ number_format($card['value']) }}">
                    <div class="metric-card {{ $card['tone'] }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="stat-label">{{ $card['label'] }}</p>
                                <p class="stat-number">{{ number_format($card['value']) }}</p>
                                <p class="stat-note">{{ $card['note'] }}</p>
                            </div>
                            <div class="metric-icon" aria-hidden="true"><i data-feather="{{ $card['icon'] }}"></i></div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <h2 class="pf-section-title">Usage across all sites</h2>
    <div class="row g-3">
        @foreach ($usageCards as $tile)
            <div class="col-sm-6 col-lg-4 col-xxl">
                <div class="usage-tile tone {{ $tile['tone'] ?? '' }}">
                    <div class="usage-icon" aria-hidden="true"><i data-feather="{{ $tile['icon'] }}"></i></div>
                    <div>
                        <div class="usage-value">{{ $tile['value'] }}</div>
                        <div class="usage-label">{{ $tile['label'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="pf-section-title">Administration</h2>
    <div class="row g-3">
        @foreach ($adminCards as $tile)
            <div class="col-sm-6 col-lg-4 col-xxl">
                <div class="usage-tile tone {{ $tile['tone'] ?? '' }}">
                    <div class="usage-icon" aria-hidden="true"><i data-feather="{{ $tile['icon'] }}"></i></div>
                    <div>
                        <div class="usage-value">{{ $tile['value'] }}</div>
                        <div class="usage-label">{{ $tile['label'] }}</div>
                        <div class="usage-note">{{ $tile['note'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="pf-section-title">Insights</h2>
    <div class="row g-3 mb-3">
        <div class="col-12">@include('platform.partials.chart', ['key' => 'growth', 'chart' => $charts['growth']])</div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-12 {{ isset($charts['signups']) ? 'col-xl-8' : '' }}">@include('platform.partials.chart', ['key' => 'activity', 'chart' => $charts['activity']])</div>
        @isset($charts['signups'])
            <div class="col-12 col-xl-4">@include('platform.partials.chart', ['key' => 'signups', 'chart' => $charts['signups']])</div>
        @endisset
    </div>
    @if (isset($charts['storage']) || isset($charts['users']))
        <div class="row g-3 mb-3">
            @foreach (['storage', 'users'] as $key)
                @isset($charts[$key])
                    <div class="col-12 {{ isset($charts['storage'], $charts['users']) ? 'col-xl-6' : '' }}">@include('platform.partials.chart', ['key' => $key, 'chart' => $charts[$key]])</div>
                @endisset
            @endforeach
        </div>
    @endif

    <h2 class="pf-section-title">Needs your attention</h2>
    <div class="row g-3">
        <div class="col-12 col-xl-6">
            <div class="card viz-card">
                <div class="card-body">
                    <div class="viz-head">
                        <div>
                            <h3 class="viz-title">Waiting for approval</h3>
                            <p class="viz-sub">Self-service sign-ups. Nothing is created until you approve.</p>
                        </div>
                        <a href="{{ route('platform.signups.index') }}" class="viz-toggle">View all</a>
                    </div>
                    @forelse ($awaiting as $signup)
                        <a href="{{ route('platform.signups.index', ['q' => $signup->subdomain]) }}" class="pf-list-item">
                            <div class="pf-site">
                                <span class="pf-site-mark">{{ mb_substr($signup->name, 0, 1) }}</span>
                                <div>
                                    <p class="pf-list-title">{{ $signup->name }}</p>
                                    <p class="pf-list-meta">{{ $signup->subdomain }} · {{ $signup->email }} · {{ $signup->created_at?->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="pf-pill warning">Review</span>
                        </a>
                    @empty
                        <div class="pf-empty"><i data-feather="inbox"></i><p class="mb-0">No sign-ups are waiting. You're all caught up.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card viz-card">
                <div class="card-body">
                    <div class="viz-head">
                        <div>
                            <h3 class="viz-title">Sites to check</h3>
                            <p class="viz-sub">Suspended or waiting for DNS</p>
                        </div>
                        <a href="{{ route('platform.tenants.index') }}" class="viz-toggle">All sites</a>
                    </div>
                    @forelse ($attention as $row)
                        <a href="{{ route('platform.tenants.show', $row['tenant']) }}" class="pf-list-item">
                            <div class="pf-site">
                                <span class="pf-site-mark">{{ mb_substr($row['tenant']->name, 0, 1) }}</span>
                                <div>
                                    <p class="pf-list-title">{{ $row['tenant']->name }}</p>
                                    <p class="pf-list-meta">{{ $row['tenant']->id }}</p>
                                </div>
                            </div>
                            <span class="d-flex flex-wrap gap-1 justify-content-end">
                                @foreach ($row['issues'] as [$issue, $tone])
                                    <span class="pf-pill {{ $tone === 'secondary' ? 'muted' : $tone }}">{{ $issue }}</span>
                                @endforeach
                            </span>
                        </a>
                    @empty
                        <div class="pf-empty"><i data-feather="shield"></i><p class="mb-0">Every site is healthy.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <h2 class="pf-section-title">Latest</h2>
    <div class="row g-3">
        <div class="col-12 col-xl-6">
            <div class="card viz-card">
                <div class="card-body">
                    <div class="viz-head">
                        <h3 class="viz-title">Newest sites</h3>
                        <a href="{{ route('platform.tenants.index') }}" class="viz-toggle">View all</a>
                    </div>
                    @forelse ($recentTenants as $tenant)
                        <a href="{{ route('platform.tenants.show', $tenant) }}" class="pf-list-item">
                            <div class="pf-site">
                                <span class="pf-site-mark">{{ mb_substr($tenant->name, 0, 1) }}</span>
                                <div>
                                    <p class="pf-list-title">{{ $tenant->name }}</p>
                                    <p class="pf-list-meta">{{ $tenant->primaryDomain() ?? $tenant->id }} · {{ $tenant->created_at?->diffForHumans() }}</p>
                                </div>
                            </div>
                            @include('platform.partials.status_pill', ['status' => $tenant->status])
                        </a>
                    @empty
                        <div class="pf-empty"><i data-feather="globe"></i><p class="mb-2">No client sites yet.</p>
                            <a href="{{ route('platform.tenants.create') }}" class="btn btn-sm btn-pf">Create the first site</a></div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card viz-card">
                <div class="card-body">
                    <div class="viz-head">
                        <h3 class="viz-title">Recent activity</h3>
                        <span class="viz-sub">Console, API and sign-ups</span>
                    </div>
                    @forelse ($activity as $log)
                        <div class="pf-list-item">
                            <div>
                                <p class="pf-list-title">{{ \Illuminate\Support\Str::headline(str_replace('.', ' ', $log->action)) }}</p>
                                <p class="pf-list-meta">{{ $log->actor }}{{ $log->tenant_id ? ' · '.$log->tenant_id : '' }} · {{ $log->created_at?->diffForHumans() }}</p>
                            </div>
                            <span class="pf-chip">{{ $log->via }}</span>
                        </div>
                    @empty
                        <div class="pf-empty"><i data-feather="activity"></i><p class="mb-0">Nothing recorded yet.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
    <script>window.PLATFORM_CHARTS = @json($charts);</script>
    <script src="{{ asset('assets/platform/charts.js') }}?v={{ @filemtime(public_path('assets/platform/charts.js')) }}"></script>
@endsection
