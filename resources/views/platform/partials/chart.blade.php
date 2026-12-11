{{-- One chart card: $key, $chart (see PlatformDashboardService::charts). --}}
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
                    <thead><tr><th>Period</th>@foreach ($chart['series'] as $s)<th class="num">{{ $s['name'] }}</th>@endforeach</tr></thead>
                    <tbody>
                    @foreach ($chart['labels'] as $i => $label)
                        <tr><td>{{ $label }}</td>@foreach ($chart['series'] as $s)<td class="num">{{ number_format($s['data'][$i]) }}</td>@endforeach</tr>
                    @endforeach
                    </tbody>
                @else
                    <thead><tr><th>Item</th><th class="num">Value</th></tr></thead>
                    <tbody>
                    @foreach ($chart['labels'] as $i => $label)
                        <tr><td>{{ $label }}</td><td class="num">{{ number_format($chart['values'][$i], is_float($chart['values'][$i]) ? 1 : 0) }}</td></tr>
                    @endforeach
                    </tbody>
                @endif
            </table>
        </div>
    </div>
</div>
