@props([
    'open' => 'false',
    'close' => '',
    'vehicleId' => 'null',
])
{{-- Lançar abastecimento — porte de components/fl/FuelDialog.tsx.

     O hodômetro é validado contra o do veículo: leitura menor que a atual é
     recusada, e a mensagem cita o valor atual e o informado. $vehicleId trava o
     veículo (na ficha do veículo o campo não aparece). --}}
@php
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<div x-data="fuelDialog(() => ({{ $vehicleId }}))" x-effect="if ({{ $open }}) sync()">
    <x-ui.modal :open="$open" :close="$close" title="$t('fuel.new')"
        subtitle="vehicle ? $q.vehicleLabel(vehicle) : ''" size="lg">
        <form id="fuel-form" @submit.prevent="submit(() => { {{ $close }} })" class="space-y-4">
            <template x-if="lockedId === null">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="fuel-vehicle"
                        x-text="$t('fuel.vehicle')"></label>
                    <select id="fuel-vehicle" x-model="vid" class="{{ $control }}">
                        <template x-for="v in selectable" :key="v.id">
                            <option :value="v.id" x-text="$q.vehicleLabel(v)"></option>
                        </template>
                    </select>
                </div>
            </template>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="fuel-odometer"
                        x-text="$t('vehicles.odometer')"></label>
                    <input id="fuel-odometer" type="number" min="0" step="1" x-model="odometer"
                        :placeholder="vehicle ? String(vehicle.odometer) : ''" class="{{ $control }}" />
                    <template x-if="vehicle">
                        <p class="mt-1 text-xs text-muted"
                            x-text="$t('fuel.currentOdometer', { km: $km(vehicle.odometer) })"></p>
                    </template>
                </div>

                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="fuel-station"
                        x-text="$t('fuel.station')"></label>
                    <input id="fuel-station" x-model="station" :placeholder="$t('fuel.stationPlaceholder')"
                        class="{{ $control }}" />
                </div>

                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="fuel-liters"
                        x-text="$t('fuel.liters')"></label>
                    <input id="fuel-liters" type="number" min="0" step="0.1" x-model="liters" class="{{ $control }}" />
                </div>

                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="fuel-price"
                        x-text="$t('fuel.pricePerLiter')"></label>
                    <input id="fuel-price" type="number" min="0" step="0.01" x-model="price" class="{{ $control }}" />
                </div>
            </div>

            <label class="flex cursor-pointer items-start gap-2.5 rounded-lg border border-themed p-3">
                <input type="checkbox" x-model="full"
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-themed accent-brand-500" />
                <span class="min-w-0">
                    <span class="block text-sm font-medium text-heading" x-text="$t('fuel.fullTank')"></span>
                    <span class="block text-xs text-muted" x-text="$t('fuel.fullTankHint')"></span>
                </span>
            </label>

            <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 text-sm dark:bg-gray-900/40">
                <span class="text-muted" x-text="$t('fuel.total')"></span>
                <span class="font-semibold text-heading" x-text="$currency(total)"></span>
            </div>

            <template x-if="error">
                <p class="flex items-start gap-2 rounded-lg bg-error-50 px-3 py-2 text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">
                    <x-icon name="alert-triangle" :size="16" class="mt-0.5 shrink-0" />
                    <span class="min-w-0" x-text="error"></span>
                </p>
            </template>
        </form>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="submit" form="fuel-form"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('fuel.save')"></button>
        </x-slot:footer>
    </x-ui.modal>
</div>

@once
    @push('scripts')
        <script>
            function fuelDialog(lockedFn) {
                return {
                    vid: '',
                    odometer: '',
                    liters: '',
                    price: '',
                    station: '',
                    full: true,
                    error: '',
                    get lockedId() {
                        const v = lockedFn();
                        return v === undefined ? null : v;
                    },
                    get selectable() {
                        return $store.fleet.vehicles.filter((v) => v.state !== 'vendido');
                    },
                    get vehicle() {
                        const id = this.lockedId !== null ? this.lockedId : Number(this.vid) || null;
                        return $store.fleet.vehicle(id);
                    },
                    get total() {
                        return (Number(this.liters) || 0) * (Number(this.price) || 0);
                    },
                    /** Ao abrir, aponta o seletor para o primeiro veículo utilizável. */
                    sync() {
                        if (this.lockedId === null && !this.vid && this.selectable.length) {
                            this.vid = String(this.selectable[0].id);
                        }
                    },
                    reset() {
                        this.odometer = '';
                        this.liters = '';
                        this.price = '';
                        this.station = '';
                        this.full = true;
                        this.error = '';
                    },
                    submit(done) {
                        this.error = '';
                        const vehicle = this.vehicle;
                        if (!vehicle) return;

                        const km = Number(this.odometer);
                        const l = Number(this.liters);
                        const p = Number(this.price);
                        if (!km || !l || !p) {
                            this.error = $t('fuel.errors.required');
                            return;
                        }

                        const result = $store.fleet.addFuel({
                            vehicleId: vehicle.id,
                            driverId: vehicle.driverId ?? ($store.fleet.drivers[0]?.id ?? 1),
                            liters: l,
                            pricePerLiter: p,
                            odometer: km,
                            station: this.station.trim() || $t('fuel.unknownStation'),
                            full: this.full,
                        });

                        if (!result.ok) {
                            // O hodômetro não anda para trás: a mensagem cita os dois valores.
                            const message =
                                result.reason === 'odometer'
                                    ? $t('fuel.errors.odometer', {
                                          current: $km(result.current),
                                          given: $km(result.given),
                                      })
                                    : $t('common.error');
                            this.error = message;
                            $store.ui.notifyError(message);
                            return;
                        }

                        $store.ui.notifySuccess($t('fuel.created'));
                        this.reset();
                        done();
                    },
                };
            }
        </script>
    @endpush
@endonce
