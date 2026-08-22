@props([
    'points' => '0',
])
{{-- Pontuação da CNH — porte de PointsBadge em components/fl/StatusPill.tsx.
     O número vem da soma das multas não recorridas, nunca de um campo gravado:
     acima do limite o motorista aparece marcado. $points é expressão Alpine. --}}
<span x-data="{ get points() { return {{ $points }} }, limit: {{ \App\Support\FlData::POINTS_LIMIT }} }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="points > limit
        ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'
        : (points >= limit / 2
            ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500'
            : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300')"
    :title="points > limit ? $t('drivers.pointsOver', { limit }) : null">
    <template x-if="points > limit">
        <span class="contents"><x-icon name="alert-triangle" :size="12" :strokeWidth="2.2" /></span>
    </template>
    <span x-text="$t('drivers.pointsValue', { count: points })"></span>
</span>
