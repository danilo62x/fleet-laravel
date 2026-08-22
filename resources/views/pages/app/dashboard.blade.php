{{-- Porte de src/pages/app/DashboardPage.tsx.

     Os quatro KPIs, o painel de composição e o gráfico saem da MESMA
     `$q.costBreakdown()`: mudar o período muda os três juntos, e nenhuma das
     leituras pode divergir da outra. Multa em recurso fica de fora da conta. --}}
@php
    $periods = \App\Support\FlData::PERIODS;
    $categories = [
        ['key' => 'maintenance', 'field' => 'maintenance', 'icon' => 'wrench', 'color' => 'text-brand-500'],
        ['key' => 'fuel', 'field' => 'fuel', 'icon' => 'fuel', 'color' => 'text-success-600'],
        ['key' => 'fines', 'field' => 'fines', 'icon' => 'ticket', 'color' => 'text-error-500'],
    ];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="dashboardPage()">
        <x-app.page-header title="$t('dashboard.title')" subtitle="$t('dashboard.subtitle')">
            <x-slot:action>
                <div class="flex flex-wrap items-center gap-1 rounded-lg border border-themed p-1">
                    @foreach ($periods as $key)
                        <button type="button" @click="$store.filters.setPeriod('{{ $key }}')"
                            class="rounded-md px-3 py-1.5 text-xs font-medium transition"
                            :class="$store.filters.period === '{{ $key }}' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'"
                            x-text="$t('periods.{{ $key }}')"></button>
                    @endforeach
                </div>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-fl.kpi-card title="$t('dashboard.kpi.active')" value="active" icon="truck" accent="'success'"
                hint="$t('dashboard.kpi.activeHint', { count: $store.fleet.vehicles.length })" />
            <x-fl.kpi-card title="$t('dashboard.kpi.inShop')" value="inShop" icon="wrench" accent="'warning'"
                hint="$t('dashboard.kpi.inShopHint')" />
            <x-fl.kpi-card title="$t('metrics.costPerKm')" value="$perKm(cost.perKm)" icon="bar-chart" accent="'brand'"
                hint="$t('dashboard.kpi.costHint', { km: $km(cost.km) })" />
            <x-fl.kpi-card title="$t('metrics.consumption')" value="$kmL(kmL)" icon="fuel" accent="'info'"
                hint="$t('dashboard.kpi.consumptionHint')" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.chart.title')"></h2>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('dashboard.chart.subtitle')"></p>
                    </div>
                    <span class="text-xs text-muted" x-text="$t('dashboard.chart.lastMonths', { count: 6 })"></span>
                </div>
                <div class="mt-4">
                    <x-fl.cost-chart points="series" />
                </div>
            </div>

            {{-- Composição do custo: a mesma quebra que alimenta o KPI. --}}
            <div class="surface-card rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.breakdown.title')"></h2>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('periods.' + $store.filters.period)"></p>

                <ul class="mt-4 space-y-3">
                    @foreach ($categories as $category)
                        <li>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="flex min-w-0 items-center gap-2 text-body">
                                    <x-icon :name="$category['icon']" :size="15" :class="$category['color']" />
                                    <span class="min-w-0 truncate" x-text="$t('metrics.{{ $category['key'] }}')"></span>
                                </span>
                                <span class="shrink-0 font-medium text-heading"
                                    x-text="$currency(cost.{{ $category['field'] }})"></span>
                            </div>
                            <div class="mt-1.5 h-1.5 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-1.5 rounded-full bg-brand-500"
                                    :style="`width: ${share(cost.{{ $category['field'] }})}%`"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-5 space-y-2 border-t border-themed pt-4 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted" x-text="$t('metrics.total')"></dt>
                        <dd class="font-semibold text-heading" x-text="$currency(cost.total)"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted" x-text="$t('metrics.km')"></dt>
                        <dd class="font-medium text-heading" x-text="$km(cost.km)"></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-muted" x-text="$t('metrics.costPerKm')"></dt>
                        <dd class="font-semibold text-brand-500" x-text="$perKm(cost.perKm)"></dd>
                    </div>
                </dl>

                <div class="mt-5 border-t border-themed pt-4">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.byKind')"></h3>
                    <ul class="mt-2 space-y-1.5 text-sm">
                        <template x-for="k in byKind" :key="k.kind">
                            <li class="flex items-center justify-between gap-2">
                                <span class="min-w-0 truncate text-muted" x-text="$t('kinds.' + k.kind + '.name')"></span>
                                <span class="shrink-0 font-medium text-heading" x-text="$kmL(k.kmL)"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            {{-- Painel único de pendências: preventiva, CNH, seguro e licenciamento
                 ordenados por urgência. --}}
            <div class="surface-card rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-heading" x-text="$t('alerts.title')"></h2>
                        <p class="mt-0.5 text-xs text-muted"
                            x-text="$t('alerts.subtitle', { km: $store.fleet.alerts.km, days: $store.fleet.alerts.days })"></p>
                    </div>
                    <a href="{{ url('/app/configuracoes') }}" class="shrink-0 text-xs font-medium text-brand-500"
                        x-text="$t('alerts.tune')"></a>
                </div>

                <template x-if="pending.length === 0">
                    <x-ui.empty-state icon="check-circle" title="$t('alerts.emptyTitle')"
                        description="$t('alerts.emptyDesc')" />
                </template>
                <template x-if="pending.length > 0">
                    <ul class="mt-4 space-y-3">
                        <template x-for="p in pending.slice(0, 8)" :key="p.id">
                            <li>
                                <x-fl.pending-row pending="p" href="pendingHref(p)" />
                            </li>
                        </template>
                    </ul>
                </template>
            </div>

            {{-- Multas em aberto (aberta + vencida). --}}
            <div class="surface-card rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.fines.title')"></h2>
                    <span class="shrink-0 text-xs text-muted"
                        x-text="$t('dashboard.fines.count', { count: unpaid.length })"></span>
                </div>

                <template x-if="unpaid.length === 0">
                    <p class="mt-6 text-sm text-muted" x-text="$t('dashboard.fines.empty')"></p>
                </template>
                <template x-if="unpaid.length > 0">
                    <ul class="mt-4 space-y-3">
                        <template x-for="f in unpaid.slice(0, 6)" :key="f.id">
                            <li class="rounded-xl border border-themed p-3">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="min-w-0 flex-1 truncate text-sm font-medium text-heading"
                                        x-text="$t('fineTypes.' + f.description)"></p>
                                    <x-fl.pills type="fine" value="f.status" />
                                </div>
                                <p class="mt-1 truncate text-xs text-muted"
                                    x-text="($store.fleet.vehicle(f.vehicleId)?.plate ?? '—') + ' · ' + ($store.fleet.driver(f.driverId)?.name ?? '—')"></p>
                                <div class="mt-1.5 flex items-center justify-between gap-2 text-xs">
                                    <span class="text-muted" x-text="$date(f.at)"></span>
                                    <span class="font-medium text-heading" x-text="$currency(f.amount)"></span>
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    get data() {
                        return $store.fleet.data;
                    },
                    get range() {
                        return $store.filters.range;
                    },
                    /** A conta única: manutenção + combustível + multas ÷ km rodado. */
                    get cost() {
                        return $q.costBreakdown(this.data, this.range);
                    },
                    /** Seis meses, um mês de cada vez, pela mesma função. */
                    get series() {
                        return $q.costSeries(this.data, 6, $lang);
                    },
                    get pending() {
                        return $store.fleet.pendencies;
                    },
                    get running() {
                        return $store.fleet.vehicles.filter((v) => v.state !== 'vendido');
                    },
                    get kmL() {
                        return $q.fleetConsumption($store.fleet.fuels, this.running);
                    },
                    get byKind() {
                        return $q.consumptionByKind($store.fleet.fuels, this.running);
                    },
                    get unpaid() {
                        return $q.openFines($store.fleet.fines);
                    },
                    get active() {
                        return $q.countByState($store.fleet.vehicles, 'ativo');
                    },
                    get inShop() {
                        return $q.countByState($store.fleet.vehicles, 'manutencao');
                    },
                    share(value) {
                        const total = this.cost.total;
                        return total > 0 ? Math.min((value / total) * 100, 100) : 0;
                    },
                    /** CNH leva para motoristas; o resto leva para a ficha do veículo. */
                    pendingHref(p) {
                        if (p.kind === 'cnh') return '{{ url('/app/motoristas') }}';
                        const vehicle = $store.fleet.vehicle(p.vehicleId);
                        return vehicle ? '{{ url('/app/veiculos') }}/' + vehicle.slug : '{{ url('/app/veiculos') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
