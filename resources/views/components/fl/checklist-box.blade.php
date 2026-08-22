@props([
    'title' => "''",
    'items' => '[]',
    'marked' => '[]',
    'toggle' => null,
    'readOnly' => 'false',
])
{{-- Checklist de saída ou de chegada — porte de components/fl/ChecklistBox.tsx.
     O de chegada é o que trava o fechamento da viagem, por isso o contador fica
     sempre à vista. $items, $marked, $readOnly e $title são expressões Alpine;
     $toggle é o corpo do @click (recebe `item`). --}}
<div class="rounded-xl border border-themed p-4"
    x-data="{
        get items() { return {{ $items }} },
        get marked() { return {{ $marked }} },
        get readOnly() { return {{ $readOnly }} },
        get done() { return this.items.filter((i) => this.marked.includes(i)).length },
        get complete() { return this.done === this.items.length },
    }">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h4 class="text-sm font-semibold text-heading" x-text="{{ $title }}"></h4>
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
            :class="complete
                ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500'">
            <template x-if="complete">
                <span class="contents"><x-icon name="check" :size="12" :strokeWidth="2.4" /></span>
            </template>
            <span x-text="$t('trips.checklistProgress', { done, total: items.length })"></span>
        </span>
    </div>

    <ul class="mt-3 grid gap-2 sm:grid-cols-2">
        <template x-for="item in items" :key="item">
            <li>
                <label class="flex items-center gap-2.5 rounded-lg border px-3 py-2 text-sm transition"
                    :class="[
                        marked.includes(item)
                            ? 'border-success-200 bg-success-50/60 dark:border-success-500/30 dark:bg-success-500/10'
                            : 'border-themed',
                        readOnly ? '' : 'cursor-pointer hover:border-brand-300',
                    ]">
                    <input type="checkbox" class="h-4 w-4 shrink-0 rounded border-themed accent-brand-500"
                        :checked="marked.includes(item)" :disabled="readOnly"
                        @change="{{ $toggle ?? '' }}" />
                    <span class="min-w-0 truncate" :class="marked.includes(item) ? 'text-heading' : 'text-body'"
                        x-text="$t('checklistItems.' + item)"></span>
                </label>
            </li>
        </template>
    </ul>
</div>
