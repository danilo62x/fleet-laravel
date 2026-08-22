@props([
    'pending' => 'p',
    'href' => null,
])
{{-- Linha do painel de pendências, com a gravidade e o atalho para o veículo —
     porte de components/fl/PendingRow.tsx. $pending e $href (quando existe) são
     expressões Alpine; sem $href a linha é uma <div> simples. --}}
@php
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} x-data="{ get p() { return {{ $pending }} } }"
    @if ($href) :href="{{ $href }}" @endif
    class="block rounded-xl border border-themed p-3 {{ $href ? 'transition hover:border-brand-300' : '' }}">
    <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
            :class="$q.toneClass($q.severityColor(p.severity))">
            <x-ui.icon-dyn expr="$q.pendingIcon(p.kind)" :names="['wrench', 'id-card', 'shield', 'file-text']" :size="18" />
        </span>
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <p class="min-w-0 truncate text-sm font-medium text-heading" x-text="$q.pendingTitle(p)"></p>
                <x-fl.pills type="severity" value="p.severity" />
            </div>
            <p class="mt-0.5 truncate text-xs text-muted" x-text="p.subject"></p>
            <p class="mt-1 text-xs font-medium text-body" x-text="$q.pendingReasonsText(p)"></p>
        </div>
        @if ($href)
            <x-icon name="chevron-right" :size="16" class="mt-1 shrink-0 text-gray-400" />
        @endif
    </div>
</{{ $tag }}>
