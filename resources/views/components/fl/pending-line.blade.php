@props([
    'pending' => 'p',
])
{{-- Linha compacta de pendência (sino de notificações) — porte de PendingLine
     em components/fl/PendingRow.tsx. $pending é uma expressão Alpine. --}}
<div class="flex items-start gap-3" x-data="{ get p() { return {{ $pending }} } }">
    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg"
        :class="$q.toneClass($q.severityColor(p.severity))">
        <x-ui.icon-dyn expr="$q.pendingIcon(p.kind)" :names="['wrench', 'id-card', 'shield', 'file-text']" :size="16" />
    </span>
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-heading" x-text="$q.pendingTitle(p)"></p>
        <p class="truncate text-xs text-muted" x-text="p.subject + ' · ' + $q.pendingReasonsText(p)"></p>
    </div>
</div>
