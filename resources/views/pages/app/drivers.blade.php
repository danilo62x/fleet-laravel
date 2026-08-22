{{-- Porte de src/pages/app/DriversPage.tsx.

     A pontuação da CNH nunca é digitada: sai da soma dos pontos das multas não
     recorridas (`$store.fleet.pointsOf`). Acima do limite o motorista aparece
     marcado e entra no filtro próprio. O vínculo com o veículo passa sempre
     pelo store, para continuar exclusivo dos dois lados. --}}
@php
    $licenseKinds = \App\Support\FlData::LICENSE_KINDS;
    $limit = \App\Support\FlData::POINTS_LIMIT;
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="driversPage()">
        <x-app.page-header title="$t('drivers.title')"
            subtitle="$t('drivers.subtitle', { count: $store.fleet.drivers.length })">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('drivers.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('drivers.searchPlaceholder')">
            <label class="flex cursor-pointer items-center gap-2 text-sm text-muted">
                <input type="checkbox" x-model="onlyCritical" class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span x-text="$t('drivers.onlyCritical', { limit })"></span>
            </label>
            <span class="text-sm text-muted" x-text="$t('drivers.criticalCount', { count: critical })"></span>
        </x-ui.filter-bar>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="id-card" title="$t('drivers.emptyTitle')" description="$t('drivers.emptyDesc')" />
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[880px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('drivers.driver')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('drivers.license')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('drivers.licenseUntil')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('drivers.points')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('drivers.vehicle')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('common.status')"></th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="d in filtered" :key="d.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <x-ui.avatar src="d.avatar" name="d.name" size="sm" />
                                            <div class="min-w-0">
                                                <p class="truncate font-medium text-heading" x-text="d.name"></p>
                                                <p class="truncate text-xs text-muted" x-text="d.phone"></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-body">
                                        <span x-text="d.license"></span>
                                        <span class="ml-2 rounded bg-gray-100 px-1.5 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300"
                                            x-text="$t('licenseKinds.' + d.licenseKind)"></span>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="block text-body" x-text="$date(d.licenseUntil)"></span>
                                        <span class="block text-xs" :class="licenseTone(d)"
                                            x-text="licenseLabel(d)"></span>
                                    </td>
                                    <td class="px-5 py-3">
                                        <x-fl.points-badge points="$store.fleet.pointsOf(d.id)" />
                                    </td>
                                    <td class="max-w-[200px] px-5 py-3">
                                        <template x-if="$store.fleet.vehicle(d.vehicleId)">
                                            <a :href="'{{ url('/app/veiculos') }}/' + $store.fleet.vehicle(d.vehicleId).slug"
                                                class="block truncate text-brand-500 hover:text-brand-600"
                                                x-text="$q.vehicleLabel($store.fleet.vehicle(d.vehicleId))"></a>
                                        </template>
                                        <template x-if="!$store.fleet.vehicle(d.vehicleId)">
                                            <span class="text-muted" x-text="$t('drivers.noVehicle')"></span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3">
                                        <x-ui.badge color="d.active ? 'success' : 'gray'" dot>
                                            <span x-text="d.active ? $t('drivers.active') : $t('drivers.inactive')"></span>
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap">
                                        <button type="button" @click="openEdit(d)" :aria-label="$t('common.edit')"
                                            class="mr-3 text-gray-400 transition hover:text-brand-500">
                                            <x-icon name="edit" :size="16" />
                                        </button>
                                        <button type="button"
                                            @click="$store.fleet.removeDriver(d.id); $store.ui.notifySuccess($t('drivers.removed'))"
                                            :aria-label="$t('common.delete')"
                                            class="text-gray-400 transition hover:text-error-500">
                                            <x-icon name="trash" :size="16" />
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        {{-- Um só diálogo serve para criar e para editar. --}}
        <x-ui.modal open="dialog" close="dialog = false"
            title="editingId === null ? $t('drivers.new') : $t('drivers.edit')" subtitle="$t('drivers.dialogHint')"
            size="lg">
            <form id="driver-form" @submit.prevent="submit()" class="grid gap-4 sm:grid-cols-2">
                <div class="min-w-0 sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="d-name"
                        x-text="$t('drivers.name')"></label>
                    <input id="d-name" x-model="form.name" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="d-license"
                        x-text="$t('drivers.license')"></label>
                    <input id="d-license" x-model="form.license" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="d-kind"
                        x-text="$t('drivers.licenseKind')"></label>
                    <select id="d-kind" x-model="form.licenseKind" class="{{ $control }}">
                        @foreach ($licenseKinds as $k)
                            <option value="{{ $k }}" x-text="$t('licenseKinds.{{ $k }}')"></option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="d-until"
                        x-text="$t('drivers.licenseUntil')"></label>
                    <input id="d-until" type="date" x-model="form.licenseUntil" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="d-phone"
                        x-text="$t('drivers.phone')"></label>
                    <input id="d-phone" x-model="form.phone" class="{{ $control }}" />
                </div>
                <div class="min-w-0 sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="d-vehicle"
                        x-text="$t('drivers.vehicle')"></label>
                    <select id="d-vehicle" x-model="form.vehicleId" class="{{ $control }}">
                        <option value="" x-text="$t('drivers.noVehicle')"></option>
                        <template x-for="v in $store.fleet.vehicles.filter((x) => x.state !== 'vendido')" :key="v.id">
                            <option :value="v.id" x-text="$q.vehicleLabel(v)"></option>
                        </template>
                    </select>
                    <p class="mt-1 text-xs text-muted" x-text="$t('vehicles.exclusiveHint')"></p>
                </div>
                <label class="flex cursor-pointer items-center gap-2 text-sm text-body sm:col-span-2">
                    <input type="checkbox" x-model="form.active" class="h-4 w-4 rounded border-themed accent-brand-500" />
                    <span x-text="$t('drivers.activeLabel')"></span>
                </label>

                <p class="rounded-lg bg-gray-50 px-3 py-2 text-xs text-muted sm:col-span-2 dark:bg-gray-900/40"
                    x-text="$t('drivers.pointsHint', { limit })"></p>

                <template x-if="error">
                    <p class="text-sm text-error-500 sm:col-span-2" x-text="error"></p>
                </template>
            </form>

            <x-slot:footer>
                <button type="button" @click="dialog = false"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.cancel')"></button>
                <button type="submit" form="driver-form"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function driversPage() {
                const blank = () => ({
                    name: '',
                    license: '',
                    licenseKind: 'B',
                    licenseUntil: '',
                    phone: '',
                    vehicleId: '',
                    active: true,
                });

                return {
                    search: '',
                    onlyCritical: false,
                    dialog: false,
                    editingId: null,
                    error: '',
                    limit: FL.pointsLimit,
                    form: blank(),

                    get filtered() {
                        const term = this.search.trim().toLowerCase();
                        return $store.fleet.drivers.filter((d) => {
                            if (this.onlyCritical && $store.fleet.pointsOf(d.id) <= this.limit) return false;
                            if (!term) return true;
                            return `${d.name} ${d.license}`.toLowerCase().includes(term);
                        });
                    },
                    get critical() {
                        return $store.fleet.drivers.filter((d) => $store.fleet.pointsOf(d.id) > this.limit).length;
                    },
                    /** Vencida em vermelho, dentro da antecedência em amarelo. */
                    licenseTone(d) {
                        const left = $q.daysUntil(d.licenseUntil);
                        if (left < 0) return 'text-error-500';
                        return left <= $store.fleet.alerts.days ? 'text-warning-600' : 'text-muted';
                    },
                    licenseLabel(d) {
                        const left = $q.daysUntil(d.licenseUntil);
                        return left < 0
                            ? $t('alerts.daysOverdue', { count: -left })
                            : $t('alerts.daysLeft', { count: left });
                    },
                    openCreate() {
                        this.editingId = null;
                        this.form = blank();
                        this.error = '';
                        this.dialog = true;
                    },
                    openEdit(d) {
                        this.editingId = d.id;
                        this.form = {
                            name: d.name,
                            license: d.license,
                            licenseKind: d.licenseKind,
                            licenseUntil: d.licenseUntil.slice(0, 10),
                            phone: d.phone,
                            vehicleId: d.vehicleId ? String(d.vehicleId) : '',
                            active: d.active,
                        };
                        this.error = '';
                        this.dialog = true;
                    },
                    submit() {
                        const f = this.form;
                        if (!f.name.trim() || !f.license.trim()) {
                            this.error = $t('validation.required');
                            return;
                        }
                        const payload = {
                            name: f.name.trim(),
                            license: f.license.trim(),
                            licenseKind: f.licenseKind,
                            licenseUntil: f.licenseUntil
                                ? new Date(f.licenseUntil).toISOString()
                                : new Date().toISOString(),
                            phone: f.phone.trim(),
                            vehicleId: f.vehicleId === '' ? null : Number(f.vehicleId),
                            active: f.active,
                        };
                        if (this.editingId !== null) {
                            $store.fleet.updateDriver(this.editingId, payload);
                            $store.ui.notifySuccess($t('drivers.updated'));
                        } else {
                            $store.fleet.addDriver(payload);
                            $store.ui.notifySuccess($t('drivers.created'));
                        }
                        this.dialog = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
