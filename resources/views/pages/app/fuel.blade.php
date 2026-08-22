{{-- Porte de src/pages/app/FuelPage.tsx.

     O consumo é SEMPRE calculado por veículo: cada um tem a própria sequência
     de tanques cheios, e só depois as linhas são reunidas em ordem
     cronológica. Um abastecimento parcial não fecha janela nenhuma — os litros
     acumulam até o próximo cheio, e a linha aparece como "acumulando". --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="fuelPage()">
        <x-app.page-header title="$t('fuel.title')" subtitle="$t('fuel.subtitle')">
            <x-slot:action>
                <button type="button" @click="dialog = true"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('fuel.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-fl.kpi-card title="$t('fuel.entries')" value="rows.length" icon="fuel" accent="'brand'" />
            <x-fl.kpi-card title="$t('fuel.liters')" value="$liters(liters)" icon="droplet" accent="'info'" />
            <x-fl.kpi-card title="$t('fuel.spent')" value="$currency(spent)" icon="dollar" accent="'warning'" />
            <x-fl.kpi-card title="$t('metrics.consumption')" value="$kmL(kmL)" icon="gauge" accent="'success'"
                hint="$t('fuel.methodShort')" />
        </div>

        <section class="surface-card mb-6 rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <h2 class="text-base font-semibold text-heading" x-text="$t('fuel.byKindTitle')"></h2>
            <p class="mt-0.5 text-xs text-muted" x-text="$t('fuel.byKindSubtitle')"></p>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <template x-for="k in byKind" :key="k.kind">
                    <div class="min-w-0 rounded-xl border border-themed p-4">
                        <dt class="truncate text-xs text-muted" x-text="$t('kinds.' + k.kind + '.name')"></dt>
                        <dd class="mt-1 text-lg font-bold text-heading" x-text="$kmL(k.kmL)"></dd>
                    </div>
                </template>
            </dl>
        </section>

        <x-ui.filter-bar>
            <x-ui.filter-select model="vehicleFilter" label="$t('fuel.vehicle')">
                <option value="todos" x-text="$t('common.all')"></option>
                <template x-for="v in $store.fleet.vehicles" :key="v.id">
                    <option :value="v.id" x-text="$q.vehicleLabel(v)"></option>
                </template>
            </x-ui.filter-select>
            <label class="flex cursor-pointer items-center gap-2 text-sm text-muted">
                <input type="checkbox" x-model="onlyFull" class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span x-text="$t('fuel.onlyFull')"></span>
            </label>
        </x-ui.filter-bar>

        <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <p class="mb-4 flex items-start gap-2 text-xs text-muted">
                <x-icon name="info" :size="14" class="mt-0.5 shrink-0" />
                <span class="min-w-0" x-text="$t('fuel.methodHint')"></span>
            </p>
            <template x-if="vehicleFilter === 'todos'">
                <x-fl.consumption-table rows="rows" :showVehicle="true" remove="$store.fleet.removeFuel(row.fuel.id)" />
            </template>
            <template x-if="vehicleFilter !== 'todos'">
                <x-fl.consumption-table rows="rows" remove="$store.fleet.removeFuel(row.fuel.id)" />
            </template>
        </div>

        <x-fl.fuel-dialog open="dialog" close="dialog = false" />
    </div>

    @push('scripts')
        <script>
            function fuelPage() {
                return {
                    vehicleFilter: 'todos',
                    onlyFull: false,
                    dialog: false,

                    /**
                     * A janela de consumo nasce por veículo; só depois as linhas são
                     * filtradas e reunidas em ordem cronológica.
                     */
                    get rows() {
                        const all = $store.fleet.vehicles.flatMap((v) => $q.consumptionRows($store.fleet.fuels, v.id));
                        return all
                            .filter((r) => (this.vehicleFilter === 'todos' ? true : String(r.fuel.vehicleId) === this.vehicleFilter))
                            .filter((r) => (this.onlyFull ? r.fuel.full : true))
                            .sort((a, b) => (a.fuel.at < b.fuel.at ? -1 : 1));
                    },
                    get liters() {
                        return this.rows.reduce((sum, r) => sum + r.fuel.liters, 0);
                    },
                    get spent() {
                        return this.rows.reduce((sum, r) => sum + $q.fuelCost(r.fuel), 0);
                    },
                    get running() {
                        return $store.fleet.vehicles.filter((v) => v.state !== 'vendido');
                    },
                    get kmL() {
                        if (this.vehicleFilter === 'todos') return $q.fleetConsumption($store.fleet.fuels, this.running);
                        return $q.fleetConsumption(
                            $store.fleet.fuels,
                            this.running.filter((v) => String(v.id) === this.vehicleFilter)
                        );
                    },
                    get byKind() {
                        return $q.consumptionByKind($store.fleet.fuels, this.running);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
