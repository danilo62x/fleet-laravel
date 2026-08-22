@props([
    'points' => '[]',
    'height' => 320,
    'showPerKm' => true,
])
{{-- Custo por categoria mês a mês — porte de components/fl/CostChart.tsx.

     A linha de custo por km vem da mesma `costBreakdown()` que alimenta o KPI,
     então as duas leituras nunca divergem. Onde não houve quilometragem no mês
     o ponto é `null`: a linha abre uma lacuna em vez de fingir custo zero.

     $points é uma expressão Alpine (lista de CostPoint). --}}
<div x-data="{
        chart: null,
        get points() { return {{ $points }} },
        options() {
            const points = this.points;
            const money = {
                seriesName: $t('metrics.maintenance'),
                labels: { formatter: (v) => $compact(Math.round(v)) },
            };
            const series = [
                { name: $t('metrics.maintenance'), type: 'column', data: points.map((p) => Math.round(p.maintenance)) },
                { name: $t('metrics.fuel'), type: 'column', data: points.map((p) => Math.round(p.fuel)) },
                { name: $t('metrics.fines'), type: 'column', data: points.map((p) => Math.round(p.fines)) },
            ];
            @if ($showPerKm)
                series.push({
                    name: $t('metrics.costPerKm'),
                    type: 'line',
                    // `null` deixa a lacuna do mês sem quilometragem à mostra.
                    data: points.map((p) => (p.perKm === null ? null : Math.round(p.perKm * 100) / 100)),
                });
            @endif
            return {
                series,
                colors: ['#465fff', '#12b76a', '#f04438', '#f79009'],
                chart: {
                    stacked: true,
                    type: 'line',
                    height: {{ $height }},
                    fontFamily: 'Outfit, sans-serif',
                    toolbar: { show: false },
                    background: 'transparent',
                },
                theme: { mode: $store.ui.darkMode ? 'dark' : 'light' },
                dataLabels: { enabled: false },
                stroke: { width: {{ $showPerKm ? '[0, 0, 0, 3]' : '[0, 0, 0]' }}, curve: 'smooth' },
                plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
                grid: { borderColor: $store.ui.darkMode ? '#1d2939' : '#e4e7ec', strokeDashArray: 4 },
                xaxis: { categories: points.map((p) => p.label), axisBorder: { show: false }, axisTicks: { show: false } },
                yaxis: @if ($showPerKm)
                    [
                        money,
                        { ...money, show: false },
                        { ...money, show: false },
                        {
                            opposite: true,
                            seriesName: $t('metrics.costPerKm'),
                            labels: { formatter: (v) => $currency(v) },
                        },
                    ]
                @else
                    [money, { ...money, show: false }, { ...money, show: false }]
                @endif,
                legend: { show: true, position: 'top', horizontalAlign: 'right' },
                tooltip: { shared: true, intersect: false, y: { formatter: (v) => $currency(v) } },
            };
        },
        render() {
            const el = this.$refs.chart;
            if (!el) return;
            if (this.chart) { this.chart.destroy(); this.chart = null; }
            this.chart = new ApexCharts(el, this.options());
            this.chart.render();
        },
        init() {
            this.$nextTick(() => this.render());
            // Refaz o gráfico quando mudam os dados, o tema ou o idioma.
            Alpine.effect(() => {
                JSON.stringify(this.points);
                $store.ui.darkMode;
                $store.ui.lang;
                this.$nextTick(() => this.render());
            });
        },
    }">
    <div x-ref="chart" class="min-h-[{{ $height }}px] w-full"></div>
</div>
