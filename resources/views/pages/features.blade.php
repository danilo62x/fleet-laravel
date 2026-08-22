{{-- Porte de src/pages/public/FeaturesPage.tsx.
     Os quatro recursos que separam este template de uma planilha: preventiva
     por km e por data, custo por km, checklist de viagem e multa que vira
     pontuação de CNH. --}}
@php
    $features = [
        ['key' => 'preventive', 'icon' => 'wrench', 'seed' => 'recurso-preventiva', 'points' => ['km', 'date', 'alert']],
        ['key' => 'costPerKm', 'icon' => 'bar-chart', 'seed' => 'recurso-custo-patio', 'points' => ['formula', 'category', 'compare']],
        ['key' => 'checklist', 'icon' => 'clipboard-check', 'seed' => 'recurso-checklist', 'points' => ['out', 'in', 'block']],
        ['key' => 'fines', 'icon' => 'ticket', 'seed' => 'recurso-multas-city', 'points' => ['points', 'limit', 'status']],
    ];
    $extras = [
        ['key' => 'consumption', 'icon' => 'fuel'],
        ['key' => 'odometer', 'icon' => 'gauge'],
        ['key' => 'documents', 'icon' => 'file-text'],
        ['key' => 'assign', 'icon' => 'id-card'],
        ['key' => 'multiLanguage', 'icon' => 'globe'],
        ['key' => 'darkMode', 'icon' => 'moon'],
    ];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="border-b border-themed">
        <div class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('features.eyebrow')"></p>
            <h1 class="mx-auto mt-2 max-w-3xl text-3xl font-bold text-heading sm:text-title-md"
                x-text="$t('features.title')"></h1>
            <p class="mx-auto mt-4 max-w-2xl text-sm text-muted sm:text-base" x-text="$t('features.subtitle')"></p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @foreach ($features as $i => $feature)
            <section class="grid items-center gap-10 border-b border-themed py-16 lg:grid-cols-2">
                <div class="min-w-0 {{ $i % 2 === 1 ? 'lg:order-2' : '' }}">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon :name="$feature['icon']" :size="24" />
                    </span>
                    <h2 class="mt-5 text-2xl font-bold text-heading" x-text="$t('features.{{ $feature['key'] }}.title')"></h2>
                    <p class="mt-3 text-sm text-muted sm:text-base" x-text="$t('features.{{ $feature['key'] }}.desc')"></p>
                    <ul class="mt-6 space-y-3">
                        @foreach ($feature['points'] as $point)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15">
                                    <x-icon name="check" :size="12" :strokeWidth="2.6" />
                                </span>
                                <span class="min-w-0 text-sm text-body"
                                    x-text="$t('features.{{ $feature['key'] }}.points.{{ $point }}')"></span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-6 rounded-xl border border-dashed border-themed p-4 text-xs text-muted"
                        x-text="$t('features.{{ $feature['key'] }}.note')"></p>
                </div>
                <div class="min-w-0 {{ $i % 2 === 1 ? 'lg:order-1' : '' }}">
                    <img src="{{ \App\Support\FlData::image($feature['seed'], 900, 640) }}" alt="" loading="lazy"
                        class="h-56 w-full rounded-2xl object-cover shadow-theme-lg sm:h-72 lg:h-80" />
                </div>
            </section>
        @endforeach
    </div>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('features.extras.title')"></h2>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($extras as $extra)
                <div class="surface-card rounded-2xl border p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon :name="$extra['icon']" :size="18" />
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-heading"
                        x-text="$t('features.extras.{{ $extra['key'] }}.title')"></h3>
                    <p class="mt-1.5 text-sm text-muted" x-text="$t('features.extras.{{ $extra['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 flex flex-wrap justify-center gap-3">
            <a href="{{ url('/precos') }}"
                class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                <span x-text="$t('features.cta')"></span>
                <x-icon name="arrow-right" :size="18" />
            </a>
            <a href="{{ url('/contato') }}"
                class="inline-flex h-12 items-center rounded-lg border border-themed px-6 text-sm font-semibold text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                x-text="$t('nav.contact')"></a>
        </div>
    </section>
</x-layout.public>
