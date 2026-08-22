@props([
    'open' => 'false',
    'close' => '',
    'vehicleId' => 'null',
])
{{-- Abrir ordem de serviço — porte de OrderOpenDialog em components/fl/OrderDialog.tsx. --}}
@php
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<div x-data="orderOpenDialog(() => ({{ $vehicleId }}))" x-effect="if ({{ $open }}) sync()">
    <x-ui.modal :open="$open" :close="$close" title="$t('maintenance.new')"
        subtitle="vehicle ? $q.vehicleLabel(vehicle) : ''" size="lg">
        <form id="order-form" @submit.prevent="submit(() => { {{ $close }} })" class="space-y-4">
            <template x-if="lockedId === null">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="order-vehicle"
                        x-text="$t('maintenance.vehicle')"></label>
                    <select id="order-vehicle" x-model="vid" class="{{ $control }}">
                        <template x-for="v in selectable" :key="v.id">
                            <option :value="v.id" x-text="$q.vehicleLabel(v)"></option>
                        </template>
                    </select>
                </div>
            </template>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="order-kind"
                        x-text="$t('maintenance.kind')"></label>
                    <select id="order-kind" x-model="kind" @change="item = items[0]" class="{{ $control }}">
                        <option value="preventiva" x-text="$t('maintenanceKinds.preventiva')"></option>
                        <option value="corretiva" x-text="$t('maintenanceKinds.corretiva')"></option>
                    </select>
                </div>

                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="order-item"
                        x-text="$t('maintenance.item')"></label>
                    <select id="order-item" x-model="item" class="{{ $control }}">
                        <template x-for="i in items" :key="i">
                            <option :value="i" x-text="$t('maintenanceItems.' + i)"></option>
                        </template>
                    </select>
                </div>

                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="order-workshop"
                        x-text="$t('maintenance.workshop')"></label>
                    <input id="order-workshop" x-model="workshop" :placeholder="$t('maintenance.workshopPlaceholder')"
                        class="{{ $control }}" />
                </div>

                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="order-cost"
                        x-text="$t('maintenance.cost')"></label>
                    <input id="order-cost" type="number" min="0" step="0.01" x-model="cost" class="{{ $control }}" />
                </div>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" @click="{{ $close }}"
                class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('common.cancel')"></button>
            <button type="submit" form="order-form"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('maintenance.open')"></button>
        </x-slot:footer>
    </x-ui.modal>
</div>

@once
    @push('scripts')
        <script>
            function orderOpenDialog(lockedFn) {
                return {
                    vid: '',
                    kind: 'preventiva',
                    item: FL.preventiveItems[0],
                    workshop: '',
                    cost: '',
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
                    get items() {
                        return this.kind === 'preventiva' ? FL.preventiveItems : FL.correctiveItems;
                    },
                    sync() {
                        if (this.lockedId === null && !this.vid && this.selectable.length) {
                            this.vid = String(this.selectable[0].id);
                        }
                    },
                    submit(done) {
                        const vehicle = this.vehicle;
                        if (!vehicle) return;
                        $store.fleet.openOrder({
                            vehicleId: vehicle.id,
                            kind: this.kind,
                            item: this.items.includes(this.item) ? this.item : this.items[0],
                            workshop: this.workshop.trim() || $t('maintenance.ownWorkshop'),
                            cost: Number(this.cost) || 0,
                            odometer: vehicle.odometer,
                        });
                        $store.ui.notifySuccess($t('maintenance.created'));
                        this.workshop = '';
                        this.cost = '';
                        done();
                    },
                };
            }
        </script>
    @endpush
@endonce
