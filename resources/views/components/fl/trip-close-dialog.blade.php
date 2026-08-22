@props([
    'open' => 'false',
    'close' => '',
    'tripId' => 'null',
])
{{-- Fechar viagem — porte de TripCloseDialog em components/fl/TripDialog.tsx.

     Duas travas: o checklist de chegada precisa estar completo (o botão fica
     desabilitado enquanto faltar item) e o hodômetro de chegada não pode ser
     menor que o atual do veículo. A viagem é lida do store pelo id, não copiada,
     para marcar o checklist liberar o botão na hora. --}}
@php
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<div x-data="tripCloseDialog(() => ({{ $tripId }}))">
    <x-ui.modal :open="$open . ' && !!trip'" :close="$close" title="$t('trips.close')"
        subtitle="trip ? trip.origin + ' → ' + trip.destination : ''" size="lg">
        <template x-if="trip">
            <form id="trip-close-form" @submit.prevent="submit(() => { {{ $close }} })" class="space-y-4">
                <x-fl.checklist-box title="$t('trips.checklistIn')" items="FL.checklistIn" marked="trip.checklistIn"
                    toggle="$store.fleet.toggleChecklist(trip.id, 'in', item)" />

                <template x-if="!complete">
                    <p class="flex items-start gap-2 rounded-lg bg-warning-50 px-3 py-2 text-sm text-warning-700 dark:bg-warning-500/10 dark:text-warning-500">
                        <x-icon name="info" :size="16" class="mt-0.5 shrink-0" />
                        <span class="min-w-0" x-text="$t('trips.checklistBlocks')"></span>
                    </p>
                </template>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="trip-km-end"
                        x-text="$t('trips.kmEnd')"></label>
                    <input id="trip-km-end" type="number" min="0" x-model="kmEnd" :placeholder="String(current)"
                        class="{{ $control }}" />
                    <p class="mt-1 text-xs text-muted" x-text="$t('fuel.currentOdometer', { km: $km(current) })"></p>
                </div>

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
            <button type="submit" form="trip-close-form" :disabled="!complete"
                :title="complete ? null : $t('trips.errors.checklistShort')"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50"
                x-text="$t('trips.confirmClose')"></button>
        </x-slot:footer>
    </x-ui.modal>
</div>

@once
    @push('scripts')
        <script>
            function tripCloseDialog(tripIdFn) {
                return {
                    kmEnd: '',
                    error: '',
                    get trip() {
                        const id = tripIdFn();
                        return id === null || id === undefined ? null : $store.fleet.trip(id);
                    },
                    get vehicle() {
                        return this.trip ? $store.fleet.vehicle(this.trip.vehicleId) : null;
                    },
                    /** O piso do hodômetro é o maior entre o do veículo e a saída da viagem. */
                    get current() {
                        if (!this.trip) return 0;
                        return Math.max(this.vehicle ? this.vehicle.odometer : 0, this.trip.kmStart);
                    },
                    get complete() {
                        return this.trip ? $q.checklistComplete(this.trip.checklistIn, FL.checklistIn) : false;
                    },
                    submit(done) {
                        this.error = '';
                        const trip = this.trip;
                        if (!trip) return;

                        const km = Number(this.kmEnd);
                        if (!km) {
                            this.error = $t('trips.errors.kmRequired');
                            return;
                        }

                        const result = $store.fleet.closeTrip(trip.id, km);
                        if (!result.ok) {
                            const message =
                                result.reason === 'checklist'
                                    ? $t('trips.errors.checklist', {
                                          items: result.missing.map((i) => $t('checklistItems.' + i)).join(', '),
                                      })
                                    : result.reason === 'odometer'
                                      ? $t('trips.errors.odometerEnd', {
                                            current: $km(result.current),
                                            given: $km(result.given),
                                        })
                                      : $t('common.error');
                            this.error = message;
                            $store.ui.notifyError(message);
                            return;
                        }

                        $store.ui.notifySuccess($t('trips.closed'));
                        this.kmEnd = '';
                        done();
                    },
                };
            }
        </script>
    @endpush
@endonce
