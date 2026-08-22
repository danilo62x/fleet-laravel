@props([
    'rows' => '[]',
    'showStation' => true,
    'showVehicle' => false,
    'remove' => null,
])
{{-- Extrato de abastecimento com o consumo calculado — porte de
     components/fl/ConsumptionTable.tsx.

     A conta é sempre `(hodômetro atual − hodômetro do cheio anterior) / litros
     da janela`: abastecimento parcial não fecha nada, só acumula litros para o
     próximo cheio, e a linha aparece como "acumulando".

     $rows é uma expressão Alpine (lista de ConsumptionRow); $remove é o corpo
     do @click de excluir (recebe `row.fuel.id`). --}}
<div x-data="{ get rows() { return {{ $rows }} }, get ordered() { return this.rows.slice().reverse() } }">
    <template x-if="rows.length === 0">
        <x-ui.empty-state icon="fuel" title="$t('fuel.emptyTitle')" description="$t('fuel.emptyDesc')" />
    </template>

    <template x-if="rows.length > 0">
        <div class="overflow-x-auto">
            <table class="w-full {{ $showVehicle ? 'min-w-[840px]' : 'min-w-[720px]' }} text-left text-sm">
                <thead>
                    <tr class="border-b border-themed">
                        <th class="py-2.5 pr-4 font-medium text-muted" x-text="$t('fuel.date')"></th>
                        @if ($showVehicle)
                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fuel.vehicle')"></th>
                        @endif
                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('vehicles.odometer')"></th>
                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fuel.liters')"></th>
                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fuel.total')"></th>
                        @if ($showStation)
                            <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('fuel.station')"></th>
                        @endif
                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('metrics.consumption')"></th>
                        @if ($remove)
                            <th class="py-2.5 pl-4"></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    <template x-for="row in ordered" :key="row.fuel.id">
                        <tr class="border-b border-themed last:border-0">
                            <td class="py-3 pr-4 whitespace-nowrap text-body" x-text="$date(row.fuel.at)"></td>
                            @if ($showVehicle)
                                <td class="px-4 py-3 whitespace-nowrap font-medium text-heading"
                                    x-text="$store.fleet.vehicle(row.fuel.vehicleId)?.plate ?? '—'"></td>
                            @endif
                            <td class="px-4 py-3 whitespace-nowrap text-body" x-text="$km(row.fuel.odometer)"></td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="text-body" x-text="$liters(row.fuel.liters)"></span>
                                <span class="ml-2 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium"
                                    :class="row.partial
                                        ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300'"
                                    x-text="row.partial ? $t('fuel.partial') : $t('fuel.full')"></span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-body"
                                x-text="$currency($q.fuelCost(row.fuel))"></td>
                            @if ($showStation)
                                <td class="max-w-[200px] truncate px-4 py-3 text-muted" :title="row.fuel.station"
                                    x-text="row.fuel.station"></td>
                            @endif
                            <td class="px-4 py-3 whitespace-nowrap">
                                <template x-if="row.kmL !== null">
                                    <span class="font-medium text-heading" x-text="$kmL(row.kmL)"></span>
                                </template>
                                <template x-if="row.kmL === null">
                                    <span class="inline-flex items-center gap-1 text-xs text-muted"
                                        :title="row.partial ? $t('fuel.partialHint') : $t('fuel.noPreviousFull')">
                                        <x-icon name="info" :size="13" />
                                        <span x-text="row.partial ? $t('fuel.accumulating') : $t('fuel.noBaseline')"></span>
                                    </span>
                                </template>
                                <template x-if="row.kmL !== null && row.km !== null">
                                    <span class="block text-[11px] text-muted"
                                        x-text="$t('fuel.window', { km: $km(row.km), liters: $liters(row.liters) })"></span>
                                </template>
                            </td>
                            @if ($remove)
                                <td class="py-3 pl-4 text-right">
                                    <button type="button" @click="{{ $remove }}" :aria-label="$t('common.delete')"
                                        class="text-gray-400 transition hover:text-error-500">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </td>
                            @endif
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </template>
</div>
