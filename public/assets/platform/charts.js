/* Platform console charts: same look as the tenant admin dashboard (ApexCharts).
   window.PLATFORM_CHARTS = { key: {type: line|column|hbar|pie|donut, labels, series|values, colors} } */
(function () {
    var charts = window.PLATFORM_CHARTS || {};
    var ink = { primary: '#0b0b0b', secondary: '#52514e', muted: '#8a8984', grid: '#eef0f4' };
    var fmt = function (v) { return Number(v).toLocaleString(); };

    function base(type, height) {
        return {
            chart: { type: type, height: height || 300, fontFamily: 'inherit', toolbar: { show: false }, zoom: { enabled: false }, animations: { speed: 400 } },
            grid: { borderColor: ink.grid, strokeDashArray: 3, xaxis: { lines: { show: false } } },
            legend: { position: 'bottom', fontSize: '12px', labels: { colors: ink.secondary }, markers: { width: 10, height: 10, radius: 3 } },
            tooltip: { theme: 'light', y: { formatter: fmt } },
            dataLabels: { enabled: false },
            xaxis: { labels: { style: { colors: ink.muted, fontSize: '11px' } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { style: { colors: ink.muted, fontSize: '11px' }, formatter: function (v) { return Math.round(v).toLocaleString(); } }, forceNiceScale: true, min: 0 }
        };
    }

    function round(c, type) {
        var o = base(type);
        var total = c.values.reduce(function (a, b) { return a + b; }, 0);
        o.series = c.values;
        o.labels = c.labels;
        o.colors = c.colors;
        o.stroke = { width: c.values.filter(function (v) { return v > 0; }).length > 1 ? 2 : 0, colors: ['#fff'] };
        o.dataLabels = { enabled: true, style: { fontSize: '11px', fontWeight: 600, colors: ['#fff'] }, dropShadow: { enabled: true, blur: 1, opacity: .45 } };
        o.legend.formatter = function (name, opts) { return name + ' · ' + fmt(opts.w.globals.series[opts.seriesIndex]); };
        o.plotOptions = { pie: { donut: { size: '64%', labels: { show: type === 'donut', total: { show: true, label: 'Total', color: ink.secondary, formatter: function () { return fmt(total); } }, value: { color: ink.primary, fontSize: '20px', fontWeight: 700 } } } } };
        delete o.xaxis; delete o.yaxis; delete o.grid;
        return o;
    }

    var builders = {
        line: function (c) {
            var o = base('area');
            o.series = c.series.map(function (s) { return { name: s.name, data: s.data }; });
            o.colors = c.series.map(function (s) { return s.color; });
            o.stroke = { width: 2.5, curve: 'smooth' };
            o.fill = { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: .28, opacityTo: .02, stops: [0, 95, 100] } };
            o.markers = { size: 0, hover: { size: 5 } };
            o.xaxis.categories = c.labels;
            o.tooltip.shared = true;
            o.legend.show = c.series.length > 1;
            return o;
        },
        column: function (c) {
            var o = base('bar');
            o.series = c.series.map(function (s) { return { name: s.name, data: s.data }; });
            o.colors = c.series.map(function (s) { return s.color; });
            o.plotOptions = { bar: { columnWidth: '48%', borderRadius: 4, borderRadiusApplication: 'end' } };
            o.stroke = { show: true, width: 2, colors: ['#fff'] };
            o.xaxis.categories = c.labels;
            o.legend.show = c.series.length > 1;
            return o;
        },
        hbar: function (c) {
            var o = base('bar', Math.max(240, c.labels.length * 34 + 60));
            o.series = [{ name: c.series, data: c.values }];
            o.colors = ['#3b82c4'];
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

    Object.keys(charts).forEach(function (key) {
        var el = document.getElementById('chart-' + key);
        if (!el || typeof ApexCharts === 'undefined' || !builders[charts[key].type]) return;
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
