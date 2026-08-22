{{-- Porte de src/pages/public/PricingPage.tsx.
     Planos por número de veículos. No anual o preço é o mensal vezes dez: paga
     dez meses e usa doze. --}}
@php
    $plans = \App\Support\FlData::plans();
    // Cada linha do comparativo diz em quais planos o recurso existe.
    $compare = [
        ['key' => 'vehicles', 'plans' => ['partida', 'estrada', 'frota']],
        ['key' => 'drivers', 'plans' => ['partida', 'estrada', 'frota']],
        ['key' => 'fuel', 'plans' => ['partida', 'estrada', 'frota']],
        ['key' => 'alerts', 'plans' => ['partida', 'estrada', 'frota']],
        ['key' => 'maintenance', 'plans' => ['estrada', 'frota']],
        ['key' => 'costPerKm', 'plans' => ['estrada', 'frota']],
        ['key' => 'checklist', 'plans' => ['estrada', 'frota']],
        ['key' => 'api', 'plans' => ['frota']],
        ['key' => 'support', 'plans' => ['frota']],
    ];
    $faq = ['change', 'limit', 'data', 'trial', 'cancel', 'invoice'];
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="pricingPage()">
        <section class="border-b border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('pricing.eyebrow')"></p>
                <h1 class="mx-auto mt-2 max-w-3xl text-3xl font-bold text-heading sm:text-title-md"
                    x-text="$t('pricing.title')"></h1>
                <p class="mx-auto mt-4 max-w-2xl text-sm text-muted sm:text-base" x-text="$t('pricing.subtitle')"></p>

                <div class="mt-8 inline-flex items-center gap-1 rounded-full border border-themed p-1">
                    <button type="button" @click="yearly = false"
                        class="rounded-full px-4 py-2 text-sm font-medium transition"
                        :class="yearly ? 'text-muted' : 'bg-brand-500 text-white'"
                        x-text="$t('pricing.monthly')"></button>
                    <button type="button" @click="yearly = true"
                        class="rounded-full px-4 py-2 text-sm font-medium transition"
                        :class="yearly ? 'bg-brand-500 text-white' : 'text-muted'"
                        x-text="$t('pricing.yearly')"></button>
                </div>
                <p class="mt-2 text-xs text-muted" x-text="$t('pricing.yearlyHint')"></p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                @foreach ($plans as $plan)
                    <div class="surface-card flex flex-col rounded-2xl border p-6 shadow-theme-sm {{ $plan['featured'] ? 'border-brand-500 ring-1 ring-brand-500' : '' }}">
                        @if ($plan['featured'])
                            <span class="mb-3 inline-flex w-fit rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                x-text="$t('pricing.popular')"></span>
                        @endif
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('plans.{{ $plan['key'] }}.name')"></h2>
                        <p class="mt-1 text-sm text-muted" x-text="$t('plans.{{ $plan['key'] }}.desc')"></p>

                        <p class="mt-5 text-title-sm font-bold break-words text-heading"
                            x-text="$currency(price({{ $plan['price'] }}))"></p>
                        <p class="text-xs text-muted" x-text="yearly ? $t('pricing.perYear') : $t('pricing.perMonth')"></p>
                        <p class="mt-1 text-sm font-medium text-brand-500"
                            x-text="$t('pricing.upTo', { count: {{ $plan['vehicles'] }} })"></p>

                        <ul class="mt-6 flex-1 space-y-2.5">
                            @foreach ($plan['features'] as $feature)
                                <li class="flex items-start gap-2.5 text-sm text-body">
                                    <x-icon name="check" :size="14" class="mt-1 shrink-0 text-success-600" />
                                    <span class="min-w-0" x-text="$t('pricing.features.{{ $feature }}')"></span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ url('/contato') }}"
                            class="mt-6 flex h-11 items-center justify-center rounded-lg text-sm font-medium transition {{ $plan['featured'] ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' }}"
                            x-text="$t('pricing.choose')"></a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Comparativo — a tabela rola na horizontal dentro do próprio contêiner. --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('pricing.compareTitle')"></h2>
                <div class="mt-8 overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="py-3 pr-4 font-medium text-muted" x-text="$t('pricing.feature')"></th>
                                @foreach ($plans as $plan)
                                    <th class="px-4 py-3 text-center font-medium text-heading"
                                        x-text="$t('plans.{{ $plan['key'] }}.name')"></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($compare as $row)
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 text-body" x-text="$t('pricing.features.{{ $row['key'] }}')"></td>
                                    @foreach ($plans as $plan)
                                        <td class="px-4 py-3 text-center">
                                            @if (in_array($plan['key'], $row['plans'], true))
                                                <x-icon name="check" :size="16" class="mx-auto text-success-600" />
                                            @else
                                                <span class="text-gray-300 dark:text-gray-600">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Perguntas frequentes --}}
        <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('pricing.faqTitle')"></h2>
            <div class="mt-8 space-y-3">
                @foreach ($faq as $key)
                    <div class="surface-card rounded-xl border">
                        <button type="button" @click="open = open === '{{ $key }}' ? null : '{{ $key }}'"
                            :aria-expanded="open === '{{ $key }}'"
                            class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left">
                            <span class="min-w-0 text-sm font-medium text-heading" x-text="$t('pricing.faq.{{ $key }}.q')"></span>
                            <x-icon name="chevron-down" :size="18" class="shrink-0 text-muted transition"
                                ::class="open === '{{ $key }}' ? 'rotate-180' : ''" />
                        </button>
                        <p x-show="open === '{{ $key }}'" x-cloak class="px-5 pb-4 text-sm text-muted"
                            x-text="$t('pricing.faq.{{ $key }}.a')"></p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function pricingPage() {
                return {
                    yearly: false,
                    open: 'change',
                    /** No anual, dez mensalidades cobrem doze meses. */
                    price(base) {
                        return this.yearly ? base * 10 : base;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
