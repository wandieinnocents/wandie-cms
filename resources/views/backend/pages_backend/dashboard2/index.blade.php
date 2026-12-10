@extends('backend.layouts_backend.master2')

@section('title')
    Dashboard
@endsection

@section('extra_styles')
    <style>
        .metric-card.navy { background: linear-gradient(135deg, #0e2e50 0%, #082039 100%) !important; }
        .metric-card.teal { background: linear-gradient(135deg, #00c194 0%, #00a376 100%) !important; }
        .metric-card.purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }
        .metric-card.info { background: linear-gradient(135deg, #3b82c4 0%, #1f5f99 100%) !important; }
        .metric-card.success { background: linear-gradient(135deg, #11998e 0%, #0b7a5c 100%) !important; }
        .metric-card.warning { background: linear-gradient(135deg, #e8890c 0%, #c26a00 100%) !important; }
        .metric-card.danger { background: linear-gradient(135deg, #d9475b 0%, #b02a3e 100%) !important; }
        .metric-card.cyan { background: linear-gradient(135deg, #1aa6b7 0%, #0f7c8a 100%) !important; }
        .metric-card { color: #fff !important; border-radius: 14px !important; padding: 1.25rem !important; min-height: 120px; height: 100%; transition: transform .15s ease, box-shadow .15s ease; }
        .metric-link { display: block; text-decoration: none; height: 100%; }
        .metric-link:hover .metric-card, .metric-link:focus-visible .metric-card { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(8, 32, 57, .18); }
        .metric-link:focus-visible { outline: 3px solid #00c194; outline-offset: 3px; border-radius: 14px; }
        .metric-card .stat-label { font-size: .8rem; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; opacity: .9; }
        .metric-card .stat-number { font-size: 1.9rem; font-weight: 700; margin: .15rem 0; font-variant-numeric: tabular-nums; }
        .metric-card .metric-icon svg { width: 28px; height: 28px; opacity: .85; }
        .dashboard-section-title { font-size: .78rem; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: #6c757d; margin: 1.75rem 0 .75rem; }
        .dashboard-greeting .accent { color: #00c194; }
        .dashboard-empty { border: 1px dashed rgba(0, 0, 0, .15); border-radius: 14px; padding: 2.5rem 1rem; text-align: center; color: #6c757d; }

        .viz-card { border: 1px solid #e9ecf2; border-radius: 14px; box-shadow: 0 1px 2px rgba(16, 24, 40, .04); height: 100%; background: #fff; }
        .viz-card .card-body { padding: 1.1rem 1.25rem; display: flex; flex-direction: column; }
        .viz-head { display: flex; justify-content: space-between; align-items: flex-start; gap: .75rem; margin-bottom: .5rem; }
        .viz-title { font-size: .98rem; font-weight: 600; color: #0b0b0b; margin: 0; }
        .viz-sub { font-size: .8rem; color: #6c757d; margin: .1rem 0 0; }
        .viz-toggle { font-size: .75rem; padding: .15rem .55rem; border-radius: 999px; border: 1px solid #dfe3eb; background: #fff; color: #52514e; white-space: nowrap; }
        .viz-toggle[aria-pressed="true"] { background: #0e2e50; border-color: #0e2e50; color: #fff; }
        .viz-chart { min-height: 300px; flex: 1; }
        .viz-table { display: none; max-height: 320px; overflow: auto; }
        .viz-card.show-table .viz-chart { display: none; }
        .viz-card.show-table .viz-table { display: block; }
        .viz-table table { font-size: .82rem; margin: 0; }
        .viz-table td.num, .viz-table th.num { text-align: right; font-variant-numeric: tabular-nums; }

        .list-card .list-item { display: flex; justify-content: space-between; gap: .75rem; padding: .65rem 0; border-bottom: 1px solid #f0f2f6; text-decoration: none; color: inherit; }
        .list-card .list-item:last-child { border-bottom: 0; }
        .list-card .list-item:hover .list-title { color: #2a78d6; }
        .list-card .list-title { font-weight: 600; font-size: .88rem; color: #0b0b0b; margin: 0; }
        .list-card .list-meta { font-size: .78rem; color: #6c757d; margin: 0; }
    </style>
@endsection

@section('navbar_left')
    <p class="dashboard-greeting">
        <span class="greeting-name">Hi, <span class="accent">{{ get_user_fullname_temporary(Auth::id()) ?? 'N/A' }}</span></span>
    </p>
@endsection

@php
    // Pack charts into rows so the layout stays balanced whatever the user may see.
    // Engagement always takes a full row of its own, first. A single round chart
    // (pie / donut) sits beside a wide one (8/4); otherwise round charts share rows
    // of two or three, and wide charts (line / bar) share rows of two or go full width.
    $chartRows = isset($charts['engagement']) ? [[['engagement', 'col-12']]] : [];
    $packed = array_diff(array_keys($charts), ['engagement']);
    $wide = array_values(array_filter($packed, fn ($k) => in_array($charts[$k]['type'], ['line', 'column', 'hbar'], true)));
    $round = array_values(array_filter($packed, fn ($k) => in_array($charts[$k]['type'], ['pie', 'donut'], true)));
    if (count($round) === 1 && $wide) {
        $chartRows[] = [[array_shift($wide), 'col-xl-8'], [array_shift($round), 'col-xl-4']];
    }
    $roundSizes = [1 => [1], 2 => [2], 3 => [3], 4 => [2, 2], 5 => [3, 2], 6 => [3, 3]][count($round)] ?? array_fill(0, (int) ceil(count($round) / 3), 3);
    foreach ($roundSizes as $size) {
        $group = array_splice($round, 0, $size);
        if ($group) {
            $chartRows[] = array_map(fn ($k) => [$k, ['col-12', 'col-xl-6', 'col-xl-4'][count($group) - 1]], $group);
        }
    }
    foreach (array_chunk($wide, 2) as $pair) {
        $chartRows[] = array_map(fn ($k) => [$k, count($pair) === 2 ? 'col-xl-6' : 'col-12'], $pair);
    }
    $hasAnything = $cards || $inventoryCards || $charts || $lists;
@endphp

@section('content')
    @if (session('messagedelete'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('messagedelete') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (! $hasAnything)
        <div class="dashboard-empty mt-3">
            <i data-feather="grid" class="mb-2" aria-hidden="true"></i>
            <p class="mb-0">There is nothing to show on your dashboard yet. Use the menu to get started.</p>
        </div>
    @endif

    @foreach (['Website at a glance' => $cards, 'Inventory' => $inventoryCards] as $sectionTitle => $sectionCards)
        @if ($sectionCards)
            <h2 class="dashboard-section-title">{{ $sectionTitle }}</h2>
            <div class="row g-3">
                @foreach ($sectionCards as $card)
                    <div class="col-sm-6 {{ count($sectionCards) === 3 ? 'col-xl-4' : 'col-xl-3' }}">
                        <a href="{{ $card['route'] }}" class="metric-link" aria-label="{{ $card['label'] }}: {{ number_format($card['value']) }}">
                            <div class="metric-card {{ $card['tone'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="stat-label mb-1">{{ $card['label'] }}</p>
                                        <p class="stat-number text-white">{{ number_format($card['value']) }}</p>
                                    </div>
                                    <div class="metric-icon" aria-hidden="true"><i data-feather="{{ $card['icon'] }}"></i></div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach

    @if ($chartRows)
        <h2 class="dashboard-section-title">Insights</h2>
        @foreach ($chartRows as $row)
            <div class="row g-3 mb-3">
                @foreach ($row as [$key, $width])
                    @php $chart = $charts[$key]; @endphp
                    <div class="col-12 {{ $width }}">
                        <div class="card viz-card" data-chart-card>
                            <div class="card-body">
                                <div class="viz-head">
                                    <div>
                                        <h3 class="viz-title">{{ $chart['title'] }}</h3>
                                        <p class="viz-sub">{{ $chart['subtitle'] }}</p>
                                    </div>
                                    <button type="button" class="viz-toggle" data-table-toggle aria-pressed="false">Table</button>
                                </div>
                                <div class="viz-chart" id="chart-{{ $key }}" role="img" aria-label="{{ $chart['title'] }}: {{ $chart['subtitle'] }}"></div>
                                <div class="viz-table">
                                    <table class="table table-sm">
                                        @if (isset($chart['series']) && is_array($chart['series']))
                                            <thead><tr><th>Month</th>@foreach ($chart['series'] as $s)<th class="num">{{ $s['name'] }}</th>@endforeach</tr></thead>
                                            <tbody>
                                                @foreach ($chart['labels'] as $i => $label)
                                                    <tr><td>{{ $label }}</td>@foreach ($chart['series'] as $s)<td class="num">{{ number_format($s['data'][$i]) }}</td>@endforeach</tr>
                                                @endforeach
                                            </tbody>
                                        @else
                                            <thead><tr><th>Item</th><th class="num">Count</th></tr></thead>
                                            <tbody>
                                                @foreach ($chart['labels'] as $i => $label)
                                                    <tr><td>{{ $label }}</td><td class="num">{{ number_format($chart['values'][$i]) }}</td></tr>
                                                @endforeach
                                            </tbody>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif

    @if ($lists)
        <h2 class="dashboard-section-title">Latest activity</h2>
        <div class="row g-3">
            @foreach ($lists as $list)
                <div class="col-12 {{ count($lists) > 1 ? 'col-xl-6' : '' }}">
                    <div class="card viz-card list-card">
                        <div class="card-body">
                            <div class="viz-head">
                                <h3 class="viz-title">{{ $list['title'] }}</h3>
                                <a href="{{ $list['route'] }}" class="viz-toggle text-decoration-none">View all</a>
                            </div>
                            @forelse ($list['items'] as $item)
                                <a href="{{ $item['url'] }}" class="list-item">
                                    <div>
                                        <p class="list-title">{{ \Illuminate\Support\Str::limit($item['title'], 70) }}</p>
                                        <p class="list-meta">{{ $item['meta'] }}</p>
                                    </div>
                                    <span class="badge bg-{{ $item['badgeTone'] }} align-self-center">{{ $item['badge'] }}</span>
                                </a>
                            @empty
                                <p class="text-muted mb-0 py-3">{{ $list['empty'] }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@section('extra_scripts')
    <script>
        (function () {
            var charts = @json($charts);
            var ink = { primary: '#0b0b0b', secondary: '#52514e', muted: '#8a8984', grid: '#eef0f4' };
            var font = 'inherit';
            var fmt = function (v) { return Number(v).toLocaleString(); };

            function base(type, height) {
                return {
                    chart: { type: type, height: height || 300, fontFamily: font, toolbar: { show: false }, zoom: { enabled: false }, animations: { speed: 400 } },
                    grid: { borderColor: ink.grid, strokeDashArray: 3, xaxis: { lines: { show: false } } },
                    legend: { position: 'bottom', fontSize: '12px', labels: { colors: ink.secondary }, markers: { width: 10, height: 10, radius: 3 } },
                    tooltip: { theme: 'light', y: { formatter: fmt } },
                    dataLabels: { enabled: false },
                    xaxis: { labels: { style: { colors: ink.muted, fontSize: '11px' } }, axisBorder: { show: false }, axisTicks: { show: false } },
                    yaxis: { labels: { style: { colors: ink.muted, fontSize: '11px' }, formatter: function (v) { return Math.round(v).toLocaleString(); } }, forceNiceScale: true, min: 0 }
                };
            }

            var builders = {
                line: function (c) {
                    var o = base('line');
                    o.series = c.series.map(function (s) { return { name: s.name, data: s.data }; });
                    o.colors = c.series.map(function (s) { return s.color; });
                    o.stroke = { width: 2, curve: 'straight' };
                    o.markers = { size: 4, strokeWidth: 2, strokeColors: '#fff', hover: { size: 6 } };
                    o.xaxis.categories = c.labels;
                    o.tooltip.shared = true;
                    o.legend.show = c.series.length > 1;
                    return o;
                },
                column: function (c) {
                    var o = base('bar');
                    o.series = c.series.map(function (s) { return { name: s.name, data: s.data }; });
                    o.colors = c.series.map(function (s) { return s.color; });
                    o.plotOptions = { bar: { columnWidth: '45%', borderRadius: 4, borderRadiusApplication: 'end' } };
                    o.stroke = { show: true, width: 2, colors: ['#fff'] };
                    o.xaxis.categories = c.labels;
                    o.legend.show = c.series.length > 1;
                    return o;
                },
                hbar: function (c) {
                    var o = base('bar', Math.max(240, c.labels.length * 34 + 60));
                    o.series = [{ name: c.series, data: c.values }];
                    o.colors = ['#2a78d6'];
                    o.plotOptions = { bar: { horizontal: true, barHeight: '60%', borderRadius: 4, borderRadiusApplication: 'end', dataLabels: { position: 'top' } } };
                    o.dataLabels = { enabled: true, textAnchor: 'start', offsetX: 18, style: { colors: [ink.primary], fontSize: '11px', fontWeight: 600 }, formatter: fmt };
                    o.grid.xaxis = { lines: { show: true } };
                    o.grid.yaxis = { lines: { show: false } };
                    o.xaxis.categories = c.labels;
                    o.xaxis.labels.formatter = function (v) { return Math.round(v).toLocaleString(); };
                    o.yaxis = { labels: { style: { colors: ink.secondary, fontSize: '12px' }, maxWidth: 160 } };
                    o.legend.show = false;
                    return o;
                },
                pie: function (c) { return round(c, 'pie'); },
                donut: function (c) { return round(c, 'donut'); }
            };

            function round(c, type) {
                var o = base(type);
                var total = c.values.reduce(function (a, b) { return a + b; }, 0);
                o.series = c.values;
                o.labels = c.labels;
                o.colors = c.colors;
                var slices = c.values.filter(function (v) { return v > 0; }).length;
                o.stroke = { width: slices > 1 ? 2 : 0, colors: ['#fff'] };
                o.dataLabels = { enabled: true, style: { fontSize: '11px', fontWeight: 600, colors: ['#fff'] }, dropShadow: { enabled: true, blur: 1, opacity: .45 } };
                o.legend.formatter = function (name, opts) { return name + ' · ' + fmt(opts.w.globals.series[opts.seriesIndex]); };
                o.plotOptions = { pie: { donut: { size: '62%', labels: { show: type === 'donut', total: { show: true, label: 'Total', color: ink.secondary, formatter: function () { return fmt(total); } }, value: { color: ink.primary, fontSize: '20px', fontWeight: 700 } } } } };
                delete o.xaxis; delete o.yaxis; delete o.grid;
                return o;
            }

            Object.keys(charts).forEach(function (key) {
                var el = document.getElementById('chart-' + key);
                if (!el || typeof ApexCharts === 'undefined') return;
                new ApexCharts(el, builders[charts[key].type](charts[key])).render();
            });

            document.querySelectorAll('[data-table-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var card = btn.closest('[data-chart-card]');
                    var on = card.classList.toggle('show-table');
                    btn.setAttribute('aria-pressed', on ? 'true' : 'false');
                    btn.textContent = on ? 'Chart' : 'Table';
                });
            });
        })();
    </script>
@endsection
