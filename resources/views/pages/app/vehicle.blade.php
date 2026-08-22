{{-- Porte de src/pages/app/VehicleDetailPage.tsx.

     O veículo é resolvido pelo slug NO CLIENTE (`$store.fleet.vehicleBySlug`),
     e não no servidor: assim editar o veículo, lançar abastecimento ou fechar
     viagem atualiza a ficha inteira sem recarregar. --}}
@php
    $tabs = [
        ['label' => "\$t('vehicle.tabs.sheet')", 'icon' => 'file-text'],
        ['label' => "\$t('vehicle.tabs.maintenance')", 'icon' => 'wrench'],
        ['label' => "\$t('vehicle.tabs.fuel')", 'icon' => 'fuel'],
        ['label' => "\$t('vehicle.tabs.trips')", 'icon' => 'route'],
        ['label' => "\$t('vehicle.tabs.fines')", 'icon' => 'ticket'],
    ];
    $crumbs = [
        ['expr' => "\$t('appNav.dashboard')", 'href' => url('/app'), 'icon' => 'dashboard'],
        ['expr' => "\$t('appNav.vehicles')", 'href' => url('/app/veiculos')],
        ['expr' => 'vehicle ? vehicle.plate : ""'],
    ];
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="vehiclePage(@js($slug))">
        {{-- Slug que não existe: mesmo estado vazio do React. --}}
        <template x-if="!vehicle">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="truck" title="$t('vehicles.notFound')" description="$t('vehicles.notFoundDesc')">
                    <a href="{{ url('/app/veiculos') }}"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white">
                        <x-icon name="arrow-left" :size="16" />
                        <span x-text="$t('appNav.vehicles')"></span>
                    </a>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="vehicle">
            <div>
                <x-app.page-header title="vehicle.plate"
                    subtitle="vehicle.brand + ' ' + vehicle.model + ' · ' + vehicle.year" :crumbs="$crumbs">
                    <x-slot:action>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-fl.pills type="kind" value="vehicle.kind" />
                            <x-fl.pills type="state" value="vehicle.state" />
                            <button type="button" @click="fuelOpen = true"
                                class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                <x-icon name="fuel" :size="16" />
                                <span x-text="$t('fuel.new')"></span>
                            </button>
                        </div>
                    </x-slot:action>
                </x-app.page-header>

                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6">
                    <x-ui.tabs :tabs="$tabs" model="tab" />

                    {{-- ---- Aba: ficha ---- --}}
                    <div x-show="tab === 0" class="mt-6">
                        <div class="grid gap-6 lg:grid-cols-3">
                            <div class="min-w-0 lg:col-span-2">
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <template x-for="(seed, i) in vehicle.seeds" :key="seed">
                                        <img :src="flImage(seed, 480, 320)" alt="" loading="lazy"
                                            class="h-32 w-full rounded-xl object-cover"
                                            :class="i === 0 ? 'sm:col-span-3 sm:h-56' : ''" />
                                    </template>
                                </div>

                                <dl class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    <template x-for="f in sheetFields" :key="f.label">
                                        <div class="min-w-0 rounded-xl border border-themed p-4">
                                            <dt class="text-xs text-muted" x-text="f.label"></dt>
                                            <dd class="mt-1 truncate text-sm font-medium text-heading" x-text="f.value"></dd>
                                        </div>
                                    </template>
                                </dl>

                                {{-- Custo dos últimos 90 dias, pela mesma costBreakdown do painel. --}}
                                <div class="mt-6 rounded-xl border border-themed p-4">
                                    <h3 class="text-sm font-semibold text-heading" x-text="$t('vehicle.cost90')"></h3>
                                    <dl class="mt-3 grid gap-3 sm:grid-cols-4">
                                        <template x-for="c in costFields" :key="c.label">
                                            <div class="min-w-0">
                                                <dt class="text-xs text-muted" x-text="c.label"></dt>
                                                <dd class="mt-0.5 truncate text-sm font-semibold text-heading" x-text="c.value"></dd>
                                            </div>
                                        </template>
                                    </dl>
                                    <p class="mt-3 text-xs text-muted"
                                        x-text="$t('vehicle.costHint', { km: $km(cost.km) })"></p>
                                </div>
                            </div>

                            <div class="min-w-0 space-y-4">
                                {{-- Documentos: seguro e licenciamento, com quanto falta. --}}
                                <div class="rounded-xl border border-themed p-4">
                                    <h3 class="text-sm font-semibold text-heading" x-text="$t('vehicle.documents')"></h3>
                                    <ul class="mt-3 space-y-3">
                                        <li class="flex items-start justify-between gap-3">
                                            <span class="flex min-w-0 items-center gap-2 text-sm text-body">
                                                <x-icon name="shield" :size="15" class="shrink-0 text-gray-400" />
                                                <span class="min-w-0 truncate" x-text="$t('vehicle.insurance')"></span>
                                            </span>
                                            <span class="shrink-0 text-right">
                                                <span class="block text-sm text-heading" x-text="$date(vehicle.insuranceUntil)"></span>
                                                <span class="block text-xs" :class="docTone(insuranceLeft)"
                                                    x-text="docLabel(insuranceLeft)"></span>
                                            </span>
                                        </li>
                                        <li class="flex items-start justify-between gap-3">
                                            <span class="flex min-w-0 items-center gap-2 text-sm text-body">
                                                <x-icon name="file-text" :size="15" class="shrink-0 text-gray-400" />
                                                <span class="min-w-0 truncate" x-text="$t('vehicle.license')"></span>
                                            </span>
                                            <span class="shrink-0 text-right">
                                                <span class="block text-sm text-heading" x-text="$date(vehicle.licenseUntil)"></span>
                                                <span class="block text-xs" :class="docTone(licenseLeft)"
                                                    x-text="docLabel(licenseLeft)"></span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>

                                {{-- Motorista vinculado — a troca é exclusiva dos dois lados. --}}
                                <div class="rounded-xl border border-themed p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-sm font-semibold text-heading" x-text="$t('vehicles.driver')"></h3>
                                        <button type="button" @click="assignOpen = true"
                                            class="text-xs font-medium text-brand-500"
                                            x-text="driver ? $t('vehicles.change') : $t('vehicles.assign')"></button>
                                    </div>
                                    <template x-if="driver">
                                        <div class="mt-3">
                                            <div class="flex items-center gap-3">
                                                <x-ui.avatar src="driver.avatar" name="driver.name" size="md" />
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-medium text-heading" x-text="driver.name"></p>
                                                    <p class="truncate text-xs text-muted"
                                                        x-text="$t('drivers.license') + ' ' + driver.license + ' · ' + $t('licenseKinds.' + driver.licenseKind)"></p>
                                                </div>
                                            </div>
                                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                                <x-fl.points-badge points="$store.fleet.pointsOf(driver.id)" />
                                                <span class="text-xs text-muted"
                                                    x-text="$t('drivers.licenseUntil') + ': ' + $date(driver.licenseUntil)"></span>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!driver">
                                        <p class="mt-3 text-sm text-muted" x-text="$t('vehicles.noDriver')"></p>
                                    </template>
                                </div>

                                <div class="rounded-xl border border-themed p-4">
                                    <h3 class="text-sm font-semibold text-heading" x-text="$t('metrics.consumption')"></h3>
                                    <p class="mt-2 text-title-sm font-bold text-heading" x-text="$kmL(kmL)"></p>
                                    <p class="mt-1 text-xs text-muted" x-text="$t('vehicle.consumptionHint')"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ---- Aba: manutenção ---- --}}
                    <div x-show="tab === 1" class="mt-6 space-y-5">
                        <x-fl.service-alert service="service" due="due" />

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-heading" x-text="$t('maintenance.history')"></h3>
                            <button type="button" @click="orderOpen = true"
                                class="inline-flex h-9 items-center gap-2 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="plus" :size="15" />
                                <span x-text="$t('maintenance.new')"></span>
                            </button>
                        </div>

                        <template x-if="orders.length === 0">
                            <x-ui.empty-state icon="wrench" title="$t('maintenance.emptyTitle')"
                                description="$t('maintenance.emptyDesc')" />
                        </template>
                        <template x-if="orders.length > 0">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[720px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-themed">
                                            <th class="py-2.5 pr-4 font-medium text-muted" x-text="$t('maintenance.item')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('maintenance.kind')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('common.status')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('vehicles.odometer')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('maintenance.workshop')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('maintenance.cost')"></th>
                                            <th class="py-2.5 pl-4"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="m in orders" :key="m.id">
                                            <tr class="border-b border-themed last:border-0">
                                                <td class="py-3 pr-4">
                                                    <p class="font-medium text-heading" x-text="$t('maintenanceItems.' + m.item)"></p>
                                                    <p class="text-xs text-muted" x-text="$date(m.doneAt || m.openedAt)"></p>
                                                </td>
                                                <td class="px-4 py-3 text-body" x-text="$t('maintenanceKinds.' + m.kind)"></td>
                                                <td class="px-4 py-3"><x-fl.pills type="order" value="m.status" /></td>
                                                <td class="px-4 py-3 whitespace-nowrap text-body" x-text="$km(m.odometer)"></td>
                                                <td class="max-w-[180px] truncate px-4 py-3 text-muted" x-text="m.workshop"></td>
                                                <td class="px-4 py-3 whitespace-nowrap text-body" x-text="$currency(m.cost)"></td>
                                                <td class="py-3 pl-4 text-right whitespace-nowrap">
                                                    <template x-if="m.status === 'aberta'">
                                                        <button type="button"
                                                            @click="$store.fleet.setOrderStatus(m.id, 'em-execucao')"
                                                            class="mr-3 text-xs font-medium text-muted hover:text-heading"
                                                            x-text="$t('maintenance.start')"></button>
                                                    </template>
                                                    <template x-if="m.status !== 'concluida'">
                                                        <button type="button" @click="completingId = m.id"
                                                            class="text-xs font-medium text-brand-500 hover:text-brand-600"
                                                            x-text="$t('maintenance.complete')"></button>
                                                    </template>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>

                    {{-- ---- Aba: abastecimento ---- --}}
                    <div x-show="tab === 2" class="mt-6 space-y-5">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-xl border border-themed p-4">
                                <p class="text-xs text-muted" x-text="$t('metrics.consumption')"></p>
                                <p class="mt-1 text-lg font-bold text-heading" x-text="$kmL(kmL)"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-4">
                                <p class="text-xs text-muted" x-text="$t('fuel.entries')"></p>
                                <p class="mt-1 text-lg font-bold text-heading" x-text="rows.length"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-4">
                                <p class="text-xs text-muted" x-text="$t('vehicles.odometer')"></p>
                                <p class="mt-1 text-lg font-bold text-heading" x-text="$km(vehicle.odometer)"></p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="min-w-0 text-xs text-muted" x-text="$t('fuel.methodHint')"></p>
                            <button type="button" @click="fuelOpen = true"
                                class="inline-flex h-9 shrink-0 items-center gap-2 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="plus" :size="15" />
                                <span x-text="$t('fuel.new')"></span>
                            </button>
                        </div>

                        <x-fl.consumption-table rows="rows" remove="$store.fleet.removeFuel(row.fuel.id)" />
                    </div>

                    {{-- ---- Aba: viagens ---- --}}
                    <div x-show="tab === 3" class="mt-6 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-heading" x-text="$t('trips.title')"></h3>
                            <button type="button" @click="tripOpen = true"
                                class="inline-flex h-9 items-center gap-2 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="plus" :size="15" />
                                <span x-text="$t('trips.new')"></span>
                            </button>
                        </div>

                        <template x-if="list.length === 0">
                            <x-ui.empty-state icon="route" title="$t('trips.emptyTitle')" description="$t('trips.emptyDesc')" />
                        </template>
                        <template x-if="list.length > 0">
                            <ul class="space-y-3">
                                <template x-for="trip in list" :key="trip.id">
                                    <li class="rounded-xl border border-themed p-4">
                                        <div class="flex flex-wrap items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-medium text-heading"
                                                    x-text="trip.origin + ' → ' + trip.destination"></p>
                                                <p class="mt-0.5 text-xs text-muted"
                                                    x-text="$date(trip.startAt) + ' · ' + $t('cargo.' + trip.cargo)"></p>
                                            </div>
                                            <div class="flex shrink-0 items-center gap-2">
                                                <x-fl.pills type="trip" value="$q.tripStatus(trip)" />
                                                <template x-if="$q.tripStatus(trip) === 'em-curso'">
                                                    <button type="button" @click="closingId = trip.id"
                                                        class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600"
                                                        x-text="$t('trips.close')"></button>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <x-fl.checklist-box title="$t('trips.checklistOut')" items="FL.checklistOut"
                                                marked="trip.checklistOut" readOnly="true" />
                                            <x-fl.checklist-box title="$t('trips.checklistIn')" items="FL.checklistIn"
                                                marked="trip.checklistIn" readOnly="true" />
                                        </div>

                                        <p class="mt-3 text-xs text-muted"
                                            x-text="$q.tripKm(trip) !== null
                                                ? $t('trips.kmDone', { km: $km($q.tripKm(trip)) })
                                                : $t('trips.kmStartOnly', { km: $km(trip.kmStart) })"></p>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>

                    {{-- ---- Aba: multas ---- --}}
                    <div x-show="tab === 4" class="mt-6">
                        <template x-if="tickets.length === 0">
                            <x-ui.empty-state icon="ticket" title="$t('fines.emptyTitle')" description="$t('fines.emptyDesc')" />
                        </template>
                        <template x-if="tickets.length > 0">
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[680px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-themed">
                                            <th class="py-2.5 pr-4 font-medium text-muted" x-text="$t('fines.infraction')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fines.code')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fines.driver')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fines.points')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fines.amount')"></th>
                                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('common.status')"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="f in tickets" :key="f.id">
                                            <tr class="border-b border-themed last:border-0">
                                                <td class="py-3 pr-4">
                                                    <p class="font-medium text-heading" x-text="$t('fineTypes.' + f.description)"></p>
                                                    <p class="text-xs text-muted" x-text="$date(f.at)"></p>
                                                </td>
                                                <td class="px-4 py-3 text-body" x-text="f.code"></td>
                                                <td class="max-w-[160px] truncate px-4 py-3 text-body"
                                                    x-text="$store.fleet.driver(f.driverId)?.name ?? '—'"></td>
                                                <td class="px-4 py-3 text-body" x-text="f.points"></td>
                                                <td class="px-4 py-3 whitespace-nowrap text-body" x-text="$currency(f.amount)"></td>
                                                <td class="px-4 py-3"><x-fl.pills type="fine" value="f.status" /></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>

        {{-- Diálogos: todos travados neste veículo. --}}
        <x-fl.driver-assign open="assignOpen" close="assignOpen = false" vehicleId="vehicle?.id ?? null" />
        <x-fl.fuel-dialog open="fuelOpen" close="fuelOpen = false" vehicleId="vehicle?.id ?? null" />
        <x-fl.order-open-dialog open="orderOpen" close="orderOpen = false" vehicleId="vehicle?.id ?? null" />
        <x-fl.order-complete-dialog open="completingId !== null" close="completingId = null" orderId="completingId" />
        <x-fl.trip-start-dialog open="tripOpen" close="tripOpen = false" vehicleId="vehicle?.id ?? null" />
        <x-fl.trip-close-dialog open="closingId !== null" close="closingId = null" tripId="closingId" />
    </div>

    @push('scripts')
        <script>
            function vehiclePage(slug) {
                return {
                    slug,
                    tab: 0,
                    assignOpen: false,
                    fuelOpen: false,
                    orderOpen: false,
                    tripOpen: false,
                    completingId: null,
                    closingId: null,

                    get vehicle() {
                        return $store.fleet.vehicleBySlug(this.slug) ?? null;
                    },
                    get driver() {
                        return this.vehicle ? $store.fleet.driver(this.vehicle.driverId) : null;
                    },
                    /** Extrato com o consumo já calculado entre tanques cheios. */
                    get rows() {
                        return this.vehicle ? $q.consumptionRows($store.fleet.fuels, this.vehicle.id) : [];
                    },
                    get service() {
                        return this.vehicle ? ($store.fleet.serviceOf(this.vehicle.id) ?? null) : null;
                    },
                    /** As duas condições da preventiva, avaliadas em separado. */
                    get due() {
                        if (!this.vehicle) return { reasons: [], kmLeft: null, daysLeft: null, due: false, overdue: false };
                        return $store.fleet.dueOf(this.vehicle);
                    },
                    get cost() {
                        if (!this.vehicle) return { maintenance: 0, fuel: 0, fines: 0, total: 0, km: 0, perKm: null };
                        return $q.costBreakdown($store.fleet.data, $q.periodRange('90d'), this.vehicle.id);
                    },
                    get list() {
                        return this.vehicle ? $q.vehicleTrips($store.fleet.trips, this.vehicle.id) : [];
                    },
                    get orders() {
                        return this.vehicle ? $q.vehicleMaintenances($store.fleet.maintenances, this.vehicle.id) : [];
                    },
                    get tickets() {
                        return this.vehicle ? $q.vehicleFines($store.fleet.fines, this.vehicle.id) : [];
                    },
                    get kmL() {
                        return this.vehicle ? $q.averageConsumption($store.fleet.fuels, this.vehicle.id) : null;
                    },
                    get insuranceLeft() {
                        return this.vehicle ? $q.daysUntil(this.vehicle.insuranceUntil) : 0;
                    },
                    get licenseLeft() {
                        return this.vehicle ? $q.daysUntil(this.vehicle.licenseUntil) : 0;
                    },
                    get sheetFields() {
                        const v = this.vehicle;
                        if (!v) return [];
                        return [
                            { label: $t('vehicles.brand'), value: v.brand },
                            { label: $t('vehicles.model'), value: v.model },
                            { label: $t('vehicles.year'), value: String(v.year) },
                            { label: $t('vehicles.odometer'), value: $km(v.odometer) },
                            { label: $t('vehicles.tank'), value: $liters(v.tankLiters) },
                            { label: $t('vehicles.acquiredAt'), value: $date(v.acquiredAt) },
                        ];
                    },
                    get costFields() {
                        const c = this.cost;
                        return [
                            { label: $t('metrics.maintenance'), value: $currency(c.maintenance) },
                            { label: $t('metrics.fuel'), value: $currency(c.fuel) },
                            { label: $t('metrics.fines'), value: $currency(c.fines) },
                            { label: $t('metrics.costPerKm'), value: $perKm(c.perKm) },
                        ];
                    },
                    /** Vencido em vermelho, dentro da antecedência em amarelo. */
                    docTone(left) {
                        if (left < 0) return 'text-error-500';
                        return left <= $store.fleet.alerts.days ? 'text-warning-600' : 'text-muted';
                    },
                    docLabel(left) {
                        if (left < 0) return $t('alerts.daysOverdue', { count: -left });
                        return left === 0 ? $t('alerts.today') : $t('alerts.daysLeft', { count: left });
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
