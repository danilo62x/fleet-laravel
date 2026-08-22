{{-- Porte de src/pages/app/MaintenancePage.tsx.

     O bloco "preventiva vencendo" filtra o painel único de pendências para
     `kind === 'preventiva'` — documento (CNH, seguro, licenciamento) tem painel
     próprio na visão geral. Cada aviso diz se venceu por quilometragem, por
     data, ou pelas duas. --}}
@php
    $statuses = \App\Support\FlData::ORDER_STATUSES;
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="maintenancePage()">
        <x-app.page-header title="$t('maintenance.title')" subtitle="$t('maintenance.subtitle')">
            <x-slot:action>
                <button type="button" @click="creating = true"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('maintenance.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <x-fl.kpi-card title="$t('maintenance.kpi.open')" value="open.length" icon="wrench" accent="'warning'" />
            <x-fl.kpi-card title="$t('maintenance.kpi.due')" value="duePlans.length" icon="clock" accent="'error'"
                hint="$t('maintenance.kpi.dueHint', { km: $store.fleet.alerts.km, days: $store.fleet.alerts.days })" />
            <x-fl.kpi-card title="$t('maintenance.kpi.cost')" value="$currency(cost.maintenance)" icon="dollar"
                accent="'brand'" hint="$t('periods.90d')" />
        </div>

        {{-- Plano preventivo vencendo. --}}
        <section class="surface-card mb-6 rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('maintenance.planTitle')"></h2>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('maintenance.planSubtitle')"></p>
                </div>
                <a href="{{ url('/app/configuracoes') }}" class="shrink-0 text-xs font-medium text-brand-500"
                    x-text="$t('alerts.tune')"></a>
            </div>

            <template x-if="duePlans.length === 0">
                <x-ui.empty-state icon="check-circle" title="$t('maintenance.planEmptyTitle')"
                    description="$t('maintenance.planEmptyDesc')" />
            </template>
            <template x-if="duePlans.length > 0">
                <ul class="mt-4 grid gap-3 lg:grid-cols-2">
                    <template x-for="p in duePlans" :key="p.id">
                        <li>
                            <x-fl.pending-row pending="p" href="planHref(p)" />
                        </li>
                    </template>
                </ul>
            </template>
        </section>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('maintenance.searchPlaceholder')">
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="todos" x-text="$t('common.all')"></option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" x-text="$t('orderStatuses.{{ $s }}')"></option>
                @endforeach
            </x-ui.filter-select>
            <x-ui.filter-select model="kind" label="$t('maintenance.kind')">
                <option value="todos" x-text="$t('common.all')"></option>
                <option value="preventiva" x-text="$t('maintenanceKinds.preventiva')"></option>
                <option value="corretiva" x-text="$t('maintenanceKinds.corretiva')"></option>
            </x-ui.filter-select>
            <span class="text-sm text-muted" x-text="$t('maintenance.showing', { count: filtered.length })"></span>
        </x-ui.filter-bar>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="wrench" title="$t('maintenance.emptyTitle')"
                    description="$t('maintenance.emptyDesc')" />
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[980px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('maintenance.item')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('maintenance.vehicle')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('maintenance.kind')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('common.status')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('maintenance.workshop')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('maintenance.next')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('maintenance.cost')"></th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="m in filtered" :key="m.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-heading" x-text="$t('maintenanceItems.' + m.item)"></p>
                                        <p class="text-xs text-muted" x-text="$date(m.doneAt || m.openedAt)"></p>
                                    </td>
                                    <td class="px-5 py-3">
                                        <template x-if="$store.fleet.vehicle(m.vehicleId)">
                                            <a :href="'{{ url('/app/veiculos') }}/' + $store.fleet.vehicle(m.vehicleId).slug"
                                                class="text-brand-500 hover:text-brand-600"
                                                x-text="$store.fleet.vehicle(m.vehicleId).plate"></a>
                                        </template>
                                        <template x-if="!$store.fleet.vehicle(m.vehicleId)">
                                            <span>—</span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3 text-body" x-text="$t('maintenanceKinds.' + m.kind)"></td>
                                    <td class="px-5 py-3"><x-fl.pills type="order" value="m.status" /></td>
                                    <td class="max-w-[180px] truncate px-5 py-3 text-muted" x-text="m.workshop"></td>
                                    <td class="px-5 py-3 text-xs whitespace-nowrap text-body">
                                        <template x-if="m.nextKm !== null">
                                            <span class="block" x-text="$km(m.nextKm)"></span>
                                        </template>
                                        <template x-if="m.nextAt !== null">
                                            <span class="block text-muted" x-text="$date(m.nextAt)"></span>
                                        </template>
                                        <template x-if="m.nextKm === null && m.nextAt === null">
                                            <span class="text-muted">—</span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-body" x-text="$currency(m.cost)"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap">
                                        <template x-if="m.status === 'aberta'">
                                            <button type="button" @click="$store.fleet.setOrderStatus(m.id, 'em-execucao')"
                                                class="mr-3 text-xs font-medium text-muted hover:text-heading"
                                                x-text="$t('maintenance.start')"></button>
                                        </template>
                                        <template x-if="m.status !== 'concluida'">
                                            <button type="button" @click="completingId = m.id"
                                                class="text-xs font-medium text-brand-500 hover:text-brand-600"
                                                x-text="$t('maintenance.complete')"></button>
                                        </template>
                                        <template x-if="m.status === 'concluida'">
                                            <button type="button"
                                                @click="$store.fleet.removeOrder(m.id); $store.ui.notifySuccess($t('maintenance.removed'))"
                                                :aria-label="$t('common.delete')"
                                                class="text-gray-400 transition hover:text-error-500">
                                                <x-icon name="trash" :size="16" />
                                            </button>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <x-fl.order-open-dialog open="creating" close="creating = false" />
        <x-fl.order-complete-dialog open="completingId !== null" close="completingId = null" orderId="completingId" />
    </div>

    @push('scripts')
        <script>
            function maintenancePage() {
                return {
                    status: 'todos',
                    kind: 'todos',
                    search: '',
                    creating: false,
                    completingId: null,

                    /** Só as pendências de preventiva. */
                    get duePlans() {
                        return $store.fleet.pendencies.filter((p) => p.kind === 'preventiva');
                    },
                    get open() {
                        return $store.fleet.openOrders;
                    },
                    get cost() {
                        return $q.costBreakdown($store.fleet.data, $q.periodRange('90d'));
                    },
                    get filtered() {
                        const term = this.search.trim().toLowerCase();
                        return $store.fleet.maintenances
                            .filter((m) => {
                                if (this.status !== 'todos' && m.status !== this.status) return false;
                                if (this.kind !== 'todos' && m.kind !== this.kind) return false;
                                if (!term) return true;
                                const vehicle = $store.fleet.vehicle(m.vehicleId);
                                return `${m.workshop} ${vehicle?.plate ?? ''}`.toLowerCase().includes(term);
                            })
                            .sort((a, b) => (a.openedAt < b.openedAt ? 1 : -1));
                    },
                    planHref(p) {
                        const vehicle = $store.fleet.vehicle(p.vehicleId);
                        return vehicle ? '{{ url('/app/veiculos') }}/' + vehicle.slug : '{{ url('/app/veiculos') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
