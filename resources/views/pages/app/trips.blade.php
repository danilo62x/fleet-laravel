{{-- Porte de src/pages/app/TripsPage.tsx.

     Duas travas no fechamento da viagem, as duas dentro do diálogo: o checklist
     de chegada precisa estar completo (o botão fica desabilitado enquanto
     faltar item) e o hodômetro de chegada não pode ser menor que o atual do
     veículo. --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="tripsPage()">
        <x-app.page-header title="$t('trips.title')" subtitle="$t('trips.subtitle')">
            <x-slot:action>
                <button type="button" @click="starting = true"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('trips.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-5 grid gap-4 sm:grid-cols-3">
            <x-fl.kpi-card title="$t('trips.kpi.total')" value="$store.fleet.trips.length" icon="route" accent="'brand'" />
            <x-fl.kpi-card title="$t('trips.kpi.running')" value="running" icon="clock" accent="'warning'"
                hint="$t('trips.kpi.runningHint')" />
            <x-fl.kpi-card title="$t('trips.kpi.km')" value="$km(totalKm)" icon="gauge" accent="'success'" />
        </div>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('trips.searchPlaceholder')">
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="todos" x-text="$t('common.all')"></option>
                <option value="em-curso" x-text="$t('tripStatuses.em-curso')"></option>
                <option value="concluida" x-text="$t('tripStatuses.concluida')"></option>
            </x-ui.filter-select>
            <x-ui.filter-select model="vehicleFilter" label="$t('trips.vehicle')">
                <option value="todos" x-text="$t('common.all')"></option>
                <template x-for="v in $store.fleet.vehicles" :key="v.id">
                    <option :value="v.id" x-text="v.plate"></option>
                </template>
            </x-ui.filter-select>
        </x-ui.filter-bar>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="route" title="$t('trips.emptyTitle')" description="$t('trips.emptyDesc')" />
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[960px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('trips.route')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('trips.vehicle')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('trips.driver')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('trips.cargo')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('trips.km')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('trips.checklists')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('common.status')"></th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="trip in filtered" :key="trip.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-heading"
                                            x-text="trip.origin + ' → ' + trip.destination"></p>
                                        <p class="text-xs text-muted" x-text="$date(trip.startAt)"></p>
                                    </td>
                                    <td class="px-5 py-3">
                                        <template x-if="$store.fleet.vehicle(trip.vehicleId)">
                                            <a :href="'{{ url('/app/veiculos') }}/' + $store.fleet.vehicle(trip.vehicleId).slug"
                                                class="text-brand-500 hover:text-brand-600"
                                                x-text="$store.fleet.vehicle(trip.vehicleId).plate"></a>
                                        </template>
                                        <template x-if="!$store.fleet.vehicle(trip.vehicleId)">
                                            <span>—</span>
                                        </template>
                                    </td>
                                    <td class="max-w-[180px] px-5 py-3">
                                        <span class="flex items-center gap-2">
                                            <template x-if="$store.fleet.driver(trip.driverId)">
                                                <x-ui.avatar src="$store.fleet.driver(trip.driverId).avatar"
                                                    name="$store.fleet.driver(trip.driverId).name" size="xs" />
                                            </template>
                                            <span class="min-w-0 truncate text-body"
                                                x-text="$store.fleet.driver(trip.driverId)?.name ?? '—'"></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-body" x-text="$t('cargo.' + trip.cargo)"></td>
                                    <td class="px-5 py-3 whitespace-nowrap"
                                        :class="$q.tripKm(trip) !== null ? 'text-body' : 'text-muted'"
                                        x-text="$q.tripKm(trip) !== null ? $km($q.tripKm(trip)) : '—'"></td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="flex items-center gap-3 text-xs">
                                            <span class="inline-flex items-center gap-1 text-muted"
                                                :title="$t('trips.checklistOut')">
                                                <x-icon name="upload" :size="13" />
                                                <span x-text="doneOut(trip) + '/' + FL.checklistOut.length"></span>
                                            </span>
                                            <span class="inline-flex items-center gap-1"
                                                :class="doneIn(trip) === FL.checklistIn.length ? 'text-success-600' : 'text-warning-600'"
                                                :title="$t('trips.checklistIn')">
                                                <x-icon name="download" :size="13" />
                                                <span x-text="doneIn(trip) + '/' + FL.checklistIn.length"></span>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3"><x-fl.pills type="trip" value="$q.tripStatus(trip)" /></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap">
                                        <template x-if="$q.tripStatus(trip) === 'em-curso'">
                                            <button type="button" @click="closingId = trip.id"
                                                class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600"
                                                x-text="$t('trips.close')"></button>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <p class="mt-4 flex items-start gap-2 text-xs text-muted">
            <x-icon name="info" :size="14" class="mt-0.5 shrink-0" />
            <span class="min-w-0" x-text="$t('trips.checklistBlocks')"></span>
        </p>

        <x-fl.trip-start-dialog open="starting" close="starting = false" />
        <x-fl.trip-close-dialog open="closingId !== null" close="closingId = null" tripId="closingId" />
    </div>

    @push('scripts')
        <script>
            function tripsPage() {
                return {
                    status: 'todos',
                    vehicleFilter: 'todos',
                    search: '',
                    starting: false,
                    closingId: null,

                    get filtered() {
                        const term = this.search.trim().toLowerCase();
                        return $store.fleet.trips.filter((trip) => {
                            if (this.status !== 'todos' && $q.tripStatus(trip) !== this.status) return false;
                            if (this.vehicleFilter !== 'todos' && String(trip.vehicleId) !== this.vehicleFilter) return false;
                            if (!term) return true;
                            return `${trip.origin} ${trip.destination}`.toLowerCase().includes(term);
                        });
                    },
                    get running() {
                        return $store.fleet.trips.filter((trip) => $q.tripStatus(trip) === 'em-curso').length;
                    },
                    /** Viagem em curso ainda não somou quilometragem. */
                    get totalKm() {
                        return $store.fleet.trips.reduce((sum, trip) => sum + ($q.tripKm(trip) ?? 0), 0);
                    },
                    doneOut(trip) {
                        return FL.checklistOut.filter((i) => trip.checklistOut.includes(i)).length;
                    },
                    doneIn(trip) {
                        return FL.checklistIn.filter((i) => trip.checklistIn.includes(i)).length;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
