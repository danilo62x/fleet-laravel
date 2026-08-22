@props([
    'open' => 'false',
    'close' => '',
    'vehicleId' => 'null',
])
{{-- Abrir viagem — porte de TripStartDialog em components/fl/TripDialog.tsx.
     A saída também é uma leitura de hodômetro: km menor que o atual é recusado. --}}
@php
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<div x-data="tripStartDialog(() => ({{ $vehicleId }}))" x-effect="if ({{ $open }}) sync()">
    <x-ui.modal :open="$open" :close="$close" title="$t('trips.new')"
        subtitle="vehicle ? $q.vehicleLabel(vehicle) : ''" size="lg">
        <template x-if="selectable.length === 0 && lockedId === null">
            <p class="text-sm text-muted" x-text="$t('trips.noVehicleAvailable')"></p>
        </template>

        <template x-if="selectable.length > 0 || lockedId !== null">
            <form id="trip-form" @submit.prevent="submit(() => { {{ $close }} })" class="space-y-4">
                <template x-if="lockedId === null">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-vehicle"
                                x-text="$t('trips.vehicle')"></label>
                            <select id="trip-vehicle" x-model="vid" class="{{ $control }}">
                                <template x-for="v in selectable" :key="v.id">
                                    <option :value="v.id" x-text="$q.vehicleLabel(v)"></option>
                                </template>
                            </select>
                        </div>
                        <div class="min-w-0">
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-driver"
                                x-text="$t('trips.driver')"></label>
                            <select id="trip-driver" x-model="did" class="{{ $control }}">
                                <option value=""
                                    x-text="vehicle && vehicle.driverId
                                        ? ($store.fleet.driver(vehicle.driverId)?.name ?? $t('trips.driver'))
                                        : $t('vehicles.noDriver')"></option>
                                <template x-for="d in $store.fleet.drivers.filter((x) => x.active)" :key="d.id">
                                    <option :value="d.id" x-text="d.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </template>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-origin"
                            x-text="$t('trips.origin')"></label>
                        <input id="trip-origin" x-model="origin" :placeholder="$t('trips.originPlaceholder')"
                            class="{{ $control }}" />
                    </div>
                    <div class="min-w-0">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-destination"
                            x-text="$t('trips.destination')"></label>
                        <input id="trip-destination" x-model="destination"
                            :placeholder="$t('trips.destinationPlaceholder')" class="{{ $control }}" />
                    </div>
                    <div class="min-w-0">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-cargo"
                            x-text="$t('trips.cargo')"></label>
                        <select id="trip-cargo" x-model="cargo" class="{{ $control }}">
                            <template x-for="c in FL.cargoKinds" :key="c">
                                <option :value="c" x-text="$t('cargo.' + c)"></option>
                            </template>
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-km"
                            x-text="$t('trips.kmStart')"></label>
                        <input id="trip-km" type="number" min="0" x-model="kmStart"
                            :placeholder="vehicle ? String(vehicle.odometer) : ''" class="{{ $control }}" />
                        <template x-if="vehicle">
                            <p class="mt-1 text-xs text-muted"
                                x-text="$t('fuel.currentOdometer', { km: $km(vehicle.odometer) })"></p>
                        </template>
                    </div>
                </div>

                <x-fl.checklist-box title="$t('trips.checklistOut')" items="FL.checklistOut" marked="marked"
                    toggle="toggle(item)" />

                <template x-if="error">
                    <p class="flex items-start gap-2 rounded-lg bg-error-50 px-3 py-2 text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">
                        <x-icon name="alert-triangle" :size="16" class="mt-0.5 shrink-0" />
                        <span class="min-w-0" x-text="error"></span>
                    </p>
                </template>
            </form>
        </template>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="submit" form="trip-form" :disabled="selectable.length === 0 && lockedId === null"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50"
                x-text="$t('trips.start')"></button>
        </x-slot:footer>
    </x-ui.modal>
</div>

@once
    @push('scripts')
        <script>
            function tripStartDialog(lockedFn) {
                return {
                    vid: '',
                    did: '',
                    origin: '',
                    destination: '',
                    cargo: FL.cargoKinds[0],
                    kmStart: '',
                    marked: [...FL.checklistOut],
                    error: '',
                    get lockedId() {
                        const v = lockedFn();
                        return v === undefined ? null : v;
                    },
                    /** Só veículo ativo e sem viagem aberta: uma de cada vez. */
                    get selectable() {
                        return $store.fleet.vehicles.filter(
                            (v) => v.state === 'ativo' && !$q.openTripOf($store.fleet.trips, v.id)
                        );
                    },
                    get vehicle() {
                        const id = this.lockedId !== null ? this.lockedId : Number(this.vid) || null;
                        return $store.fleet.vehicle(id);
                    },
                    sync() {
                        if (this.lockedId === null && !this.vid && this.selectable.length) {
                            this.vid = String(this.selectable[0].id);
                        }
                    },
                    toggle(item) {
                        const i = this.marked.indexOf(item);
                        if (i === -1) this.marked.push(item);
                        else this.marked.splice(i, 1);
                    },
                    submit(done) {
                        this.error = '';
                        const vehicle = this.vehicle;
                        if (!vehicle) return;

                        if (!this.origin.trim() || !this.destination.trim()) {
                            this.error = $t('trips.errors.route');
                            return;
                        }

                        const driverId =
                            this.did === '' ? (vehicle.driverId ?? ($store.fleet.drivers[0]?.id ?? 1)) : Number(this.did);
                        const km = Number(this.kmStart) || vehicle.odometer;

                        const result = $store.fleet.addTrip({
                            vehicleId: vehicle.id,
                            driverId,
                            origin: this.origin.trim(),
                            destination: this.destination.trim(),
                            cargo: this.cargo,
                            kmStart: km,
                            checklistOut: this.marked,
                        });

                        if (!result.ok) {
                            const message =
                                result.reason === 'odometer'
                                    ? $t('trips.errors.odometerStart', {
                                          current: $km(result.current),
                                          given: $km(result.given),
                                      })
                                    : $t('common.error');
                            this.error = message;
                            $store.ui.notifyError(message);
                            return;
                        }

                        $store.ui.notifySuccess($t('trips.created'));
                        this.origin = '';
                        this.destination = '';
                        this.kmStart = '';
                        this.marked = [...FL.checklistOut];
                        done();
                    },
                };
            }
        </script>
    @endpush
@endonce
