@props([
    'open' => 'false',
    'close' => '',
    'orderId' => 'null',
])
{{-- Concluir a ordem — porte de OrderCompleteDialog em components/fl/OrderDialog.tsx.

     Sendo preventiva, o próximo vencimento é definido aqui: é dele que saem as
     duas condições do alerta (por km e por data). --}}
@php
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<div x-data="orderCompleteDialog(() => ({{ $orderId }}))">
    <x-ui.modal :open="$open . ' && !!order'" :close="$close" title="$t('maintenance.complete')"
        subtitle="vehicle ? $q.vehicleLabel(vehicle) : ''">
        <template x-if="order">
            <form id="order-complete-form" @submit.prevent="submit(() => { {{ $close }} })" class="space-y-4">
                <p class="text-sm text-muted"
                    x-text="$t('maintenance.completeHint', { item: $t('maintenanceItems.' + order.item) })"></p>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="complete-cost"
                        x-text="$t('maintenance.cost')"></label>
                    <input id="complete-cost" type="number" min="0" step="0.01" x-model="cost"
                        :placeholder="String(order.cost)" class="{{ $control }}" />
                </div>

                <template x-if="preventive">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="complete-next-km"
                                x-text="$t('maintenance.nextKm')"></label>
                            <input id="complete-next-km" type="number" min="0" x-model="nextKm"
                                :placeholder="String(suggestedKm)" class="{{ $control }}" />
                            <p class="mt-1 text-xs text-muted" x-text="$km(suggestedKm)"></p>
                        </div>
                        <div class="min-w-0">
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="complete-next-at"
                                x-text="$t('maintenance.nextAt')"></label>
                            <input id="complete-next-at" type="date" x-model="nextAt" class="{{ $control }}" />
                            <p class="mt-1 text-xs text-muted" x-text="$t('maintenance.nextAtHint')"></p>
                        </div>
                    </div>
                </template>

                <p class="flex items-start gap-2 rounded-lg bg-brand-50 px-3 py-2 text-xs text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                    <x-icon name="info" :size="14" class="mt-0.5 shrink-0" />
                    <span class="min-w-0" x-text="$t('maintenance.planExplainer')"></span>
                </p>
            </form>
        </template>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="submit" form="order-complete-form"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('maintenance.confirmComplete')"></button>
        </x-slot:footer>
    </x-ui.modal>
</div>

@once
    @push('scripts')
        <script>
            function orderCompleteDialog(orderIdFn) {
                return {
                    cost: '',
                    nextKm: '',
                    nextAt: '',
                    get order() {
                        const id = orderIdFn();
                        return id === null || id === undefined ? null : $q.maintenanceById($store.fleet.maintenances, id);
                    },
                    get vehicle() {
                        return this.order ? $store.fleet.vehicle(this.order.vehicleId) : null;
                    },
                    get preventive() {
                        return !!this.order && this.order.kind === 'preventiva';
                    },
                    /** Sugestão de próximo vencimento: hodômetro + intervalo do tipo. */
                    get suggestedKm() {
                        const v = this.vehicle;
                        return v ? v.odometer + FL.kindProfile[v.kind].serviceKm : 0;
                    },
                    get suggestedAt() {
                        const d = new Date();
                        d.setMonth(d.getMonth() + 6);
                        return d;
                    },
                    submit(done) {
                        const order = this.order;
                        if (!order) return;
                        $store.fleet.completeOrder(order.id, {
                            cost: Number(this.cost) || order.cost,
                            nextKm: this.preventive ? Number(this.nextKm) || this.suggestedKm : null,
                            nextAt: this.preventive
                                ? new Date(this.nextAt || this.suggestedAt.toISOString().slice(0, 10)).toISOString()
                                : null,
                        });
                        $store.ui.notifySuccess($t('maintenance.completed'));
                        this.cost = '';
                        this.nextKm = '';
                        this.nextAt = '';
                        done();
                    },
                };
            }
        </script>
    @endpush
@endonce
