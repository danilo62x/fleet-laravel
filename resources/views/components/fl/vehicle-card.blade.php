@props([
    'vehicle' => 'v',
])
{{-- Cartão do veículo na vitrine da listagem — porte de components/fl/VehicleCard.tsx.
     $vehicle é uma expressão Alpine. Motorista e consumo saem do store: nenhum
     dos dois é campo gravado no veículo. --}}
<a x-data="{
        get v() { return {{ $vehicle }} },
        get driver() { return $store.fleet.driver(this.v.driverId) },
        get kmL() { return $q.averageConsumption($store.fleet.fuels, this.v.id) },
    }"
    :href="'{{ url('/app/veiculos') }}/' + v.slug"
    class="surface-card group flex flex-col overflow-hidden rounded-2xl border shadow-theme-sm transition hover:border-brand-300">
    <div class="relative h-40 w-full overflow-hidden">
        <img :src="flImage(v.seeds[0], 640, 400)" :alt="v.brand + ' ' + v.model" loading="lazy"
            class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
        <span class="absolute top-3 left-3">
            <x-fl.pills type="state" value="v.state" />
        </span>
    </div>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="truncate text-base font-semibold text-heading" x-text="v.plate"></p>
                <p class="truncate text-sm text-muted" x-text="v.brand + ' ' + v.model + ' · ' + v.year"></p>
            </div>
            <x-fl.pills type="kind" value="v.kind" />
        </div>

        <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
            <div class="min-w-0">
                <dt class="text-muted" x-text="$t('vehicles.odometer')"></dt>
                <dd class="mt-0.5 truncate font-medium text-heading" x-text="$km(v.odometer)"></dd>
            </div>
            <div class="min-w-0">
                <dt class="text-muted" x-text="$t('metrics.consumption')"></dt>
                <dd class="mt-0.5 truncate font-medium text-heading" x-text="$kmL(kmL)"></dd>
            </div>
        </dl>

        <div class="mt-4 flex items-center gap-2 border-t border-themed pt-3 text-xs text-muted">
            <x-icon name="user" :size="14" />
            <span class="min-w-0 truncate" x-text="driver ? driver.name : $t('vehicles.noDriver')"></span>
        </div>
    </div>
</a>
