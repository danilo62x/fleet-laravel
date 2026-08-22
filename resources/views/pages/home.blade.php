{{-- Porte de src/pages/public/HomePage.tsx.
     Os números da operação não são texto fixo: contagem de veículos, de
     motoristas, de viagens, hodômetro somado e consumo médio da frota saem do
     store, pelas mesmas funções que a área logada usa. --}}
@php
    $controls = [
        ['key' => 'vehicles', 'icon' => 'truck'],
        ['key' => 'drivers', 'icon' => 'id-card'],
        ['key' => 'trips', 'icon' => 'route'],
        ['key' => 'maintenance', 'icon' => 'wrench'],
        ['key' => 'fuel', 'icon' => 'fuel'],
        ['key' => 'fines', 'icon' => 'ticket'],
    ];
    $steps = [
        ['key' => 'register', 'icon' => 'plus-circle'],
        ['key' => 'record', 'icon' => 'clipboard-check'],
        ['key' => 'watch', 'icon' => 'bell'],
        ['key' => 'decide', 'icon' => 'bar-chart'],
    ];
    $testimonials = \App\Support\FlData::testimonials();
    $plans = \App\Support\FlData::plans();
    $heroImage = \App\Support\FlData::image('hero-estrada', 900, 640);
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="homePage()">
        {{-- Hero: o overlay é absolute inset-0 e o conteúdo relative; nada de -z-10. --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-brand-700">
            <div class="absolute inset-0 opacity-30">
                <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-white/20 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-brand-900/40 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 md:py-28 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white">
                            <x-icon name="gauge" :size="14" />
                            <span x-text="$t('home.hero.badge')"></span>
                        </span>
                        <h1 class="mt-5 text-3xl leading-tight font-bold text-white sm:text-title-md lg:text-title-lg"
                            x-text="$t('home.hero.title')"></h1>
                        <p class="mt-5 max-w-xl text-base text-white/85 sm:text-lg" x-text="$t('home.hero.subtitle')"></p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('login') }}"
                                class="inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                                <x-icon name="log-in" :size="18" />
                                <span x-text="$t('home.hero.demo')"></span>
                            </a>
                            <a href="{{ url('/precos') }}"
                                class="inline-flex h-12 items-center gap-2 rounded-lg border border-white/40 px-6 text-sm font-semibold text-white transition hover:bg-white/10">
                                <span x-text="$t('home.hero.plans')"></span>
                                <x-icon name="arrow-right" :size="18" />
                            </a>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm text-white/85">
                            <span class="inline-flex items-center gap-2">
                                <x-icon name="check-circle" :size="16" />
                                <span x-text="$t('home.hero.noInstall')"></span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <x-icon name="shield-check" :size="16" />
                                <span x-text="$t('home.hero.lgpd')"></span>
                            </span>
                        </div>
                    </div>

                    <div class="relative min-w-0">
                        <img src="{{ $heroImage }}" alt=""
                            class="h-64 w-full rounded-3xl object-cover shadow-theme-xl sm:h-80 lg:h-96" />
                        <div class="surface-card absolute -bottom-6 left-4 right-4 rounded-2xl border p-4 shadow-theme-lg sm:left-8 sm:right-auto sm:w-64">
                            <p class="text-xs text-muted" x-text="$t('metrics.consumption')"></p>
                            <p class="mt-1 text-title-sm font-bold text-heading" x-text="$kmL(kmL)"></p>
                            <p class="mt-1 text-xs text-muted" x-text="$t('home.hero.consumptionHint')"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Números da operação — todos derivados do store. --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-14 pt-16 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="item in numbers" :key="item.label">
                        <div class="min-w-0 text-center">
                            <p class="text-title-sm font-bold break-words text-brand-500" x-text="item.value"></p>
                            <p class="mt-1 text-sm text-muted" x-text="item.label"></p>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- O que o sistema controla --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase"
                    x-text="$t('home.controls.eyebrow')"></p>
                <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.controls.title')"></h2>
                <p class="mt-3 text-sm text-muted" x-text="$t('home.controls.subtitle')"></p>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($controls as $control)
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon :name="$control['icon']" :size="20" />
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-heading"
                            x-text="$t('home.controls.{{ $control['key'] }}.title')"></h3>
                        <p class="mt-1.5 text-sm text-muted" x-text="$t('home.controls.{{ $control['key'] }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Tipos atendidos — a contagem por tipo vem de $q.countByKind. --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase"
                            x-text="$t('home.kinds.eyebrow')"></p>
                        <h2 class="mt-1 text-2xl font-bold text-heading" x-text="$t('home.kinds.title')"></h2>
                    </div>
                    <a href="{{ url('/frota') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-500">
                        <span x-text="$t('home.kinds.all')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="k in kinds" :key="k.kind">
                        <a href="{{ url('/frota') }}" class="rounded-2xl border border-themed p-5 transition hover:border-brand-300">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-ui.icon-dyn expr="$q.kindIcon(k.kind)" :names="['car', 'van', 'truck', 'bus']" :size="22" />
                            </span>
                            <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('kinds.' + k.kind + '.name')"></h3>
                            <p class="mt-1 text-sm text-muted" x-text="$t('home.kinds.count', { count: k.count })"></p>
                        </a>
                    </template>
                </div>
            </div>
        </section>

        {{-- Como funciona --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.steps.eyebrow')"></p>
                <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.steps.title')"></h2>
            </div>
            <ol class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $i => $step)
                    <li class="relative rounded-2xl border border-themed p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white">{{ $i + 1 }}</span>
                        <h3 class="mt-4 flex items-center gap-2 text-base font-semibold text-heading">
                            <x-icon :name="$step['icon']" :size="18" class="text-brand-500" />
                            <span class="min-w-0 truncate" x-text="$t('home.steps.{{ $step['key'] }}.title')"></span>
                        </h3>
                        <p class="mt-1.5 text-sm text-muted" x-text="$t('home.steps.{{ $step['key'] }}.desc')"></p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Depoimentos --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase"
                        x-text="$t('home.testimonials.eyebrow')"></p>
                    <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm"
                        x-text="$t('home.testimonials.title')"></h2>
                </div>
                <div class="mt-10 grid gap-6 lg:grid-cols-3">
                    @foreach ($testimonials as $item)
                        <figure class="rounded-2xl border border-themed p-6">
                            <x-icon name="quote" :size="22" class="text-brand-300" />
                            <blockquote class="mt-3 text-sm leading-relaxed text-body"
                                x-text="$t('home.testimonials.{{ $item['key'] }}.text')"></blockquote>
                            <figcaption class="mt-5 flex items-center gap-3">
                                <x-ui.avatar src="'{{ $item['avatar'] }}'" name="'{{ $item['name'] }}'" size="sm" />
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold text-heading">{{ $item['name'] }}</span>
                                    <span class="block truncate text-xs text-muted"
                                        x-text="$t('home.testimonials.{{ $item['key'] }}.role')"></span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Planos --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.plans.eyebrow')"></p>
                <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.plans.title')"></h2>
                <p class="mt-3 text-sm text-muted" x-text="$t('home.plans.subtitle')"></p>
            </div>
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="surface-card flex flex-col rounded-2xl border p-6 shadow-theme-sm {{ $plan['featured'] ? 'border-brand-500 ring-1 ring-brand-500' : '' }}">
                        @if ($plan['featured'])
                            <span class="mb-3 inline-flex w-fit rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                x-text="$t('pricing.popular')"></span>
                        @endif
                        <h3 class="text-lg font-semibold text-heading" x-text="$t('plans.{{ $plan['key'] }}.name')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('pricing.upTo', { count: {{ $plan['vehicles'] }} })"></p>
                        <p class="mt-4 text-title-sm font-bold text-heading" x-text="$currency({{ $plan['price'] }})"></p>
                        <p class="text-xs text-muted" x-text="$t('pricing.perMonth')"></p>
                        <a href="{{ url('/precos') }}"
                            class="mt-6 flex h-11 items-center justify-center rounded-lg text-sm font-medium transition {{ $plan['featured'] ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}"
                            x-text="$t('pricing.choose')"></a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Chamada final --}}
        <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-brand-600 to-brand-800 px-6 py-12 text-center md:px-12">
                <h2 class="text-2xl font-bold text-white sm:text-title-sm" x-text="$t('home.cta.title')"></h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-white/85" x-text="$t('home.cta.subtitle')"></p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('login') }}"
                        class="inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                        <span x-text="$t('home.cta.enter')"></span>
                        <x-icon name="arrow-right" :size="18" />
                    </a>
                    <a href="{{ url('/contato') }}"
                        class="inline-flex h-12 items-center rounded-lg border border-white/40 px-6 text-sm font-semibold text-white transition hover:bg-white/10"
                        x-text="$t('home.cta.talk')"></a>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function homePage() {
                return {
                    /** Veículo vendido sai da vitrine: ele não é mais frota. */
                    get active() {
                        return $store.fleet.vehicles.filter((v) => v.state !== 'vendido');
                    },
                    get kinds() {
                        return $q.countByKind(this.active);
                    },
                    /** Consumo médio da frota, entre abastecimentos com tanque cheio. */
                    get kmL() {
                        return $q.fleetConsumption($store.fleet.fuels, this.active);
                    },
                    get numbers() {
                        return [
                            { value: $number(this.active.length), label: $t('home.numbers.vehicles') },
                            {
                                value: $number($store.fleet.drivers.filter((d) => d.active).length),
                                label: $t('home.numbers.drivers'),
                            },
                            { value: $number($store.fleet.trips.length), label: $t('home.numbers.trips') },
                            { value: $km($q.totalOdometer(this.active)), label: $t('home.numbers.km') },
                        ];
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
