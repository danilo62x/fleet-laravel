{{-- Porte de src/pages/public/FleetPage.tsx.
     Vitrine dos quatro tipos atendidos. O consumo de cada tipo é calculado
     (`$q.consumptionByKind`), não escrito: comparar o km/l de um caminhão com o
     de um carro não diz nada, então a média sai por tipo. --}}
@php
    $showcase = \App\Support\FlData::kindShowcase();
    $profiles = \App\Support\FlData::KIND_PROFILE;
    $kindIcons = ['leve' => 'car', 'utilitario' => 'van', 'caminhao' => 'truck', 'onibus' => 'bus'];
    $notes = ['mixed', 'documents', 'scale'];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="fleetPage()">
        <section class="border-b border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase"
                    x-text="$t('fleetPage.eyebrow')"></p>
                <h1 class="mx-auto mt-2 max-w-3xl text-3xl font-bold text-heading sm:text-title-md"
                    x-text="$t('fleetPage.title')"></h1>
                <p class="mx-auto mt-4 max-w-2xl text-sm text-muted sm:text-base" x-text="$t('fleetPage.subtitle')"></p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-2">
                @foreach ($showcase as $entry)
                    @php $profile = $profiles[$entry['kind']]; @endphp
                    <article class="surface-card overflow-hidden rounded-2xl border shadow-theme-sm">
                        <img src="{{ \App\Support\FlData::image($entry['seed'], 900, 500) }}" alt="" loading="lazy"
                            class="h-48 w-full object-cover sm:h-56" />
                        <div class="p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="flex items-center gap-2 text-xl font-bold text-heading">
                                        <x-icon :name="$kindIcons[$entry['kind']]" :size="20" class="text-brand-500" />
                                        <span class="min-w-0 truncate" x-text="$t('kinds.{{ $entry['kind'] }}.name')"></span>
                                    </h2>
                                    <p class="mt-1 text-sm text-muted" x-text="$t('kinds.{{ $entry['kind'] }}.desc')"></p>
                                </div>
                                <span class="shrink-0 rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                    x-text="$t('fleetPage.inDemo', { count: countOf('{{ $entry['kind'] }}') })"></span>
                            </div>

                            <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-themed pt-5 text-sm sm:grid-cols-4">
                                <div class="min-w-0">
                                    <dt class="text-xs text-muted" x-text="$t('fleetPage.tank')"></dt>
                                    <dd class="mt-0.5 font-medium text-heading" x-text="$liters({{ $profile['tank'] }})"></dd>
                                </div>
                                <div class="min-w-0">
                                    <dt class="text-xs text-muted" x-text="$t('metrics.consumption')"></dt>
                                    <dd class="mt-0.5 font-medium text-heading" x-text="$kmL(kmLOf('{{ $entry['kind'] }}'))"></dd>
                                </div>
                                <div class="min-w-0">
                                    <dt class="text-xs text-muted" x-text="$t('fleetPage.serviceEvery')"></dt>
                                    <dd class="mt-0.5 font-medium text-heading" x-text="$km({{ $profile['serviceKm'] }})"></dd>
                                </div>
                                <div class="min-w-0">
                                    <dt class="text-xs text-muted" x-text="$t('fleetPage.fuelType')"></dt>
                                    <dd class="mt-0.5 font-medium text-heading"
                                        x-text="$t('{{ $profile['diesel'] ? 'fleetPage.diesel' : 'fleetPage.gasoline' }}')"></dd>
                                </div>
                            </dl>

                            <ul class="mt-5 space-y-2">
                                @foreach (['a', 'b', 'c'] as $spec)
                                    <li class="flex items-start gap-2.5 text-sm text-body">
                                        <x-icon name="check" :size="14" class="mt-1 shrink-0 text-success-600" />
                                        <span class="min-w-0" x-text="$t('kinds.{{ $entry['kind'] }}.specs.{{ $spec }}')"></span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-3">
                    @foreach ($notes as $note)
                        <div class="min-w-0">
                            <h3 class="text-base font-semibold text-heading" x-text="$t('fleetPage.notes.{{ $note }}.title')"></h3>
                            <p class="mt-1.5 text-sm text-muted" x-text="$t('fleetPage.notes.{{ $note }}.desc')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-heading" x-text="$t('fleetPage.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-muted" x-text="$t('fleetPage.ctaDesc')"></p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ url('/precos') }}"
                    class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                    <span x-text="$t('nav.pricing')"></span>
                    <x-icon name="arrow-right" :size="18" />
                </a>
                <a href="{{ url('/contato') }}"
                    class="inline-flex h-12 items-center rounded-lg border border-themed px-6 text-sm font-semibold text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('nav.contact')"></a>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function fleetPage() {
                return {
                    get active() {
                        return $store.fleet.vehicles.filter((v) => v.state !== 'vendido');
                    },
                    /** Consumo médio por tipo — a mesma conta da área logada. */
                    get byKind() {
                        return $q.consumptionByKind($store.fleet.fuels, this.active);
                    },
                    countOf(kind) {
                        return this.active.filter((v) => v.kind === kind).length;
                    },
                    kmLOf(kind) {
                        const row = this.byKind.find((b) => b.kind === kind);
                        return row ? row.kmL : null;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
