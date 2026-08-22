{{-- Porte de src/pages/app/VehiclesPage.tsx.

     Busca e filtros vivem no store `fl-filters` (persistidos), então voltar da
     ficha de um veículo mantém o recorte. O consumo da coluna é calculado por
     veículo — nunca é campo gravado. --}}
@php
    $kinds = \App\Support\FlData::KINDS;
    $states = \App\Support\FlData::STATES;
    $kindIcons = ['leve' => 'car', 'utilitario' => 'van', 'caminhao' => 'truck', 'onibus' => 'bus'];
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="vehiclesPage()">
        <x-app.page-header title="$t('vehicles.title')"
            subtitle="$t('vehicles.subtitle', { count: $store.fleet.vehicles.length })">
            <x-slot:action>
                <div class="flex items-center gap-2">
                    <div class="hidden items-center gap-1 rounded-lg border border-themed p-1 sm:flex">
                        <button type="button" @click="view = 'table'" :aria-label="$t('vehicles.view.table')"
                            class="flex h-8 w-8 items-center justify-center rounded-md transition"
                            :class="view === 'table' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'">
                            <x-icon name="list" :size="16" />
                        </button>
                        <button type="button" @click="view = 'grid'" :aria-label="$t('vehicles.view.grid')"
                            class="flex h-8 w-8 items-center justify-center rounded-md transition"
                            :class="view === 'grid' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'">
                            <x-icon name="grid" :size="16" />
                        </button>
                    </div>
                    <button type="button" @click="dialog = true"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="plus" :size="16" />
                        <span x-text="$t('vehicles.new')"></span>
                    </button>
                </div>
            </x-slot:action>
        </x-app.page-header>

        <x-ui.filter-bar search="$store.filters.search" searchPlaceholder="$t('vehicles.searchPlaceholder')">
            <x-ui.filter-select model="$store.filters.kind" label="$t('vehicles.kind')">
                <option value="todos" x-text="$t('common.all')"></option>
                @foreach ($kinds as $k)
                    <option value="{{ $k }}" x-text="$t('kinds.{{ $k }}.name')"></option>
                @endforeach
            </x-ui.filter-select>
            <x-ui.filter-select model="$store.filters.state" label="$t('vehicles.state')">
                <option value="todos" x-text="$t('common.all')"></option>
                @foreach ($states as $s)
                    <option value="{{ $s }}" x-text="$t('states.{{ $s }}')"></option>
                @endforeach
            </x-ui.filter-select>
            <span class="text-sm text-muted" x-text="$t('vehicles.showing', { count: filtered.length })"></span>
        </x-ui.filter-bar>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="truck" title="$t('vehicles.emptyTitle')" description="$t('vehicles.emptyDesc')">
                    <button type="button" @click="$store.filters.clear()"
                        class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="filtered.length > 0 && view === 'grid'">
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="v in filtered" :key="v.id">
                    <x-fl.vehicle-card vehicle="v" />
                </template>
            </div>
        </template>

        <template x-if="filtered.length > 0 && view === 'table'">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[840px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.plate')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.vehicle')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.year')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.kind')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.state')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.odometer')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.consumption')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('vehicles.driver')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="v in filtered" :key="v.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <a :href="'{{ url('/app/veiculos') }}/' + v.slug"
                                            class="inline-flex items-center gap-2 font-medium text-heading hover:text-brand-500">
                                            <x-ui.icon-dyn expr="$q.kindIcon(v.kind)" :names="['car', 'van', 'truck', 'bus']"
                                                :size="16" iconClass="text-gray-400" />
                                            <span x-text="v.plate"></span>
                                        </a>
                                    </td>
                                    <td class="max-w-[220px] truncate px-5 py-3 text-body"
                                        x-text="v.brand + ' ' + v.model"></td>
                                    <td class="px-5 py-3 text-body" x-text="v.year"></td>
                                    <td class="px-5 py-3"><x-fl.pills type="kind" value="v.kind" /></td>
                                    <td class="px-5 py-3"><x-fl.pills type="state" value="v.state" /></td>
                                    <td class="px-5 py-3 whitespace-nowrap text-body" x-text="$km(v.odometer)"></td>
                                    <td class="px-5 py-3 whitespace-nowrap text-body"
                                        x-text="$kmL($q.averageConsumption($store.fleet.fuels, v.id))"></td>
                                    <td class="max-w-[180px] truncate px-5 py-3"
                                        :class="$store.fleet.driver(v.driverId) ? 'text-body' : 'text-muted'"
                                        x-text="$store.fleet.driver(v.driverId)?.name ?? $t('vehicles.noDriver')"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        {{-- Novo veículo. O vínculo com o motorista passa pelo assignDriver do
             store, para continuar exclusivo dos dois lados. --}}
        <x-ui.modal open="dialog" close="dialog = false" title="$t('vehicles.new')" subtitle="$t('vehicles.newHint')"
            size="lg">
            <form id="vehicle-form" @submit.prevent="create()" class="grid gap-4 sm:grid-cols-2">
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-plate"
                        x-text="$t('vehicles.plate')"></label>
                    <input id="v-plate" x-model="form.plate" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-kind"
                        x-text="$t('vehicles.kind')"></label>
                    <select id="v-kind" x-model="form.kind" class="{{ $control }}">
                        @foreach ($kinds as $k)
                            <option value="{{ $k }}" x-text="$t('kinds.{{ $k }}.name')"></option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-brand"
                        x-text="$t('vehicles.brand')"></label>
                    <input id="v-brand" x-model="form.brand" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-model"
                        x-text="$t('vehicles.model')"></label>
                    <input id="v-model" x-model="form.model" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-year"
                        x-text="$t('vehicles.year')"></label>
                    <input id="v-year" type="number" x-model="form.year" class="{{ $control }}" />
                </div>
                <div class="min-w-0">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-odo"
                        x-text="$t('vehicles.odometer')"></label>
                    <input id="v-odo" type="number" min="0" x-model="form.odometer" class="{{ $control }}" />
                </div>
                <div class="min-w-0 sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="v-driver"
                        x-text="$t('vehicles.driver')"></label>
                    <select id="v-driver" x-model="form.driverId" class="{{ $control }}">
                        <option value="" x-text="$t('vehicles.noDriver')"></option>
                        <template x-for="d in $store.fleet.drivers.filter((x) => x.active)" :key="d.id">
                            <option :value="d.id" x-text="d.name"></option>
                        </template>
                    </select>
                    <p class="mt-1 text-xs text-muted" x-text="$t('vehicles.exclusiveHint')"></p>
                </div>

                <template x-if="error">
                    <p class="text-sm text-error-500 sm:col-span-2" x-text="error"></p>
                </template>
            </form>

            <x-slot:footer>
                <button type="button" @click="dialog = false"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.cancel')"></button>
                <button type="submit" form="vehicle-form"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function vehiclesPage() {
                return {
                    view: 'table',
                    dialog: false,
                    error: '',
                    form: {
                        plate: '',
                        brand: '',
                        model: '',
                        year: String(new Date().getFullYear()),
                        kind: 'leve',
                        odometer: '0',
                        driverId: '',
                    },
                    /** Busca por placa, marca, modelo ou ano, mais os dois filtros. */
                    get filtered() {
                        const term = $store.filters.search.trim().toLowerCase();
                        const kind = $store.filters.kind;
                        const state = $store.filters.state;
                        return $store.fleet.vehicles.filter((v) => {
                            if (kind !== 'todos' && v.kind !== kind) return false;
                            if (state !== 'todos' && v.state !== state) return false;
                            if (!term) return true;
                            return `${v.plate} ${v.brand} ${v.model} ${v.year}`.toLowerCase().includes(term);
                        });
                    },
                    create() {
                        const f = this.form;
                        if (!f.plate.trim() || !f.brand.trim() || !f.model.trim()) {
                            this.error = $t('validation.required');
                            return;
                        }
                        // Seguro e licenciamento nascem com um ano de validade.
                        const in12 = new Date();
                        in12.setFullYear(in12.getFullYear() + 1);
                        $store.fleet.addVehicle({
                            plate: f.plate.trim(),
                            brand: f.brand.trim(),
                            model: f.model.trim(),
                            year: Number(f.year) || new Date().getFullYear(),
                            kind: f.kind,
                            state: 'ativo',
                            odometer: Number(f.odometer) || 0,
                            insuranceUntil: in12.toISOString(),
                            licenseUntil: in12.toISOString(),
                            driverId: f.driverId === '' ? null : Number(f.driverId),
                        });
                        $store.ui.notifySuccess($t('vehicles.created'));
                        this.form.plate = '';
                        this.form.brand = '';
                        this.form.model = '';
                        this.form.odometer = '0';
                        this.form.driverId = '';
                        this.error = '';
                        this.dialog = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
