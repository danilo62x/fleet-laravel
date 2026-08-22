@props([
    'title' => "''",
    'value' => "''",
    'icon' => 'chart',
    'accent' => "'brand'",
    'hint' => null,
    'trend' => null,
    'trendValue' => null,
])
{{-- Cartão de indicador — porte de components/fl/KpiCard.tsx.
     $title, $value, $accent, $hint, $trend e $trendValue são expressões Alpine. --}}
<div class="surface-card rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6"
    x-data="{
        get accent() { return {{ $accent }} },
        get trend() { return {{ $trend ?? 'null' }} },
    }">
    <div class="flex items-start justify-between gap-3">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
            :class="({
                brand: 'bg-brand-50 dark:bg-brand-500/15',
                success: 'bg-success-50 dark:bg-success-500/15',
                warning: 'bg-warning-50 dark:bg-warning-500/15',
                error: 'bg-error-50 dark:bg-error-500/15',
                info: 'bg-blue-light-50 dark:bg-blue-light-500/15',
            })[accent]">
            <span :class="({
                    brand: 'text-brand-500',
                    success: 'text-success-600',
                    warning: 'text-warning-600',
                    error: 'text-error-500',
                    info: 'text-blue-light-500',
                })[accent]">
                <x-icon :name="$icon" :size="22" />
            </span>
        </div>
        @if ($trend)
            <template x-if="trend">
                <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                    :class="trend === 'up'
                        ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500'
                        : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'">
                    <x-ui.icon-dyn expr="trend === 'up' ? 'arrow-up' : 'arrow-down'" :names="['arrow-up', 'arrow-down']"
                        :size="12" :strokeWidth="2.5" />
                    <span x-text="{{ $trendValue ?? "''" }}"></span>
                </span>
            </template>
        @endif
    </div>
    <div class="mt-5 min-w-0">
        <span class="text-sm text-muted" x-text="{{ $title }}"></span>
        <h4 class="mt-2 text-title-sm font-bold break-words text-heading" x-text="{{ $value }}"></h4>
        @if ($hint)
            <p class="mt-1 text-xs text-muted" x-text="{{ $hint }}"></p>
        @endif
    </div>
</div>
