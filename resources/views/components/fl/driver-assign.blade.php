@props([
    'open' => 'false',
    'close' => '',
    'vehicleId' => 'null',
])
{{-- Vincular motorista — porte de components/fl/DriverAssign.tsx.

     O aviso mostra o que a troca vai desfazer: o vínculo é exclusivo dos dois
     lados, então tanto o veículo anterior do motorista quanto o motorista
     anterior do veículo ficam livres. --}}
<div x-data="driverAssign(() => ({{ $vehicleId }}))" x-effect="if ({{ $open }}) sync()">
    <x-ui.modal :open="$open . ' && !!vehicle'" :close="$close" title="$t('vehicles.assignTitle')"
        subtitle="vehicle ? $q.vehicleLabel(vehicle) : ''">
        <template x-if="vehicle">
            <div>
                <label class="block text-sm font-medium text-heading" for="assign-driver"
                    x-text="$t('vehicles.driver')"></label>
                <select id="assign-driver" x-model="selected"
                    class="focus-ring mt-2 w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                    <option value="" x-text="$t('vehicles.noDriver')"></option>
                    <template x-for="d in $store.fleet.drivers.filter((x) => x.active)" :key="d.id">
                        <option :value="d.id" x-text="d.name + ' · ' + $t('licenseKinds.' + d.licenseKind)"></option>
                    </template>
                </select>

                <ul class="mt-4 space-y-2 text-xs">
                    <template x-if="currentDriver && currentDriver.id !== nextId">
                        <li class="flex items-start gap-2 rounded-lg bg-warning-50 px-3 py-2 text-warning-700 dark:bg-warning-500/10 dark:text-warning-500">
                            <x-icon name="alert-triangle" :size="14" class="mt-0.5 shrink-0" />
                            <span x-text="$t('vehicles.willRelease', { name: currentDriver.name })"></span>
                        </li>
                    </template>
                    <template x-if="releasedVehicle">
                        <li class="flex items-start gap-2 rounded-lg bg-warning-50 px-3 py-2 text-warning-700 dark:bg-warning-500/10 dark:text-warning-500">
                            <x-icon name="alert-triangle" :size="14" class="mt-0.5 shrink-0" />
                            <span x-text="$t('vehicles.willFreeVehicle', { plate: releasedVehicle.plate, name: nextDriver?.name ?? '' })"></span>
                        </li>
                    </template>
                    <li class="flex items-start gap-2 text-muted">
                        <x-icon name="info" :size="14" class="mt-0.5 shrink-0" />
                        <span x-text="$t('vehicles.exclusiveHint')"></span>
                    </li>
                </ul>
            </div>
        </template>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="button" @click="submit(() => { {{ $close }} })"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('common.save')"></button>
        </x-slot:footer>
    </x-ui.modal>
</div>

@once
    @push('scripts')
        <script>
            function driverAssign(vehicleIdFn) {
                return {
                    selected: '',
                    synced: null,
                    get vehicle() {
                        const id = vehicleIdFn();
                        return id === null || id === undefined ? null : $store.fleet.vehicle(id);
                    },
                    get nextId() {
                        return this.selected === '' ? null : Number(this.selected);
                    },
                    get nextDriver() {
                        return $store.fleet.driver(this.nextId);
                    },
                    get currentDriver() {
                        return this.vehicle ? $store.fleet.driver(this.vehicle.driverId) : null;
                    },
                    /** O veículo que o motorista escolhido larga ao ser vinculado aqui. */
                    get releasedVehicle() {
                        const d = this.nextDriver;
                        if (!d || d.vehicleId === null || !this.vehicle || d.vehicleId === this.vehicle.id) return null;
                        return $store.fleet.vehicle(d.vehicleId) ?? null;
                    },
                    /** Ao abrir para outro veículo, o seletor volta para o vínculo atual. */
                    sync() {
                        const v = this.vehicle;
                        if (!v || this.synced === v.id) return;
                        this.synced = v.id;
                        this.selected = v.driverId === null ? '' : String(v.driverId);
                    },
                    submit(done) {
                        const v = this.vehicle;
                        if (!v) return;
                        const id = this.nextId;
                        const name = this.nextDriver?.name ?? '';
                        $store.fleet.assignDriver(v.id, id);
                        $store.ui.notifySuccess(
                            id === null ? $t('vehicles.unlinked') : $t('vehicles.linked', { name })
                        );
                        this.synced = null;
                        done();
                    },
                };
            }
        </script>
    @endpush
@endonce
