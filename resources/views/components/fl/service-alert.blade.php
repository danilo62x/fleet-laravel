@props([
    'service' => 'null',
    'due' => 'null',
])
{{-- Situação do plano preventivo do veículo — porte de components/fl/ServiceAlert.tsx.
     As duas condições aparecem sempre: a que disparou fica marcada, com quanto
     falta (ou quanto passou). $service e $due são expressões Alpine. --}}
<div x-data="{
        get service() { return {{ $service }} },
        get due() { return {{ $due }} },
        get kmFired() { return this.due && this.due.reasons.includes('km') },
        get dateFired() { return this.due && this.due.reasons.includes('date') },
    }">
    <template x-if="!service">
        <div class="flex items-start gap-3 rounded-xl border border-dashed border-themed p-4">
            <x-icon name="info" :size="18" class="mt-0.5 shrink-0 text-gray-400" />
            <p class="text-sm text-muted" x-text="$t('maintenance.noPlan')"></p>
        </div>
    </template>

    <template x-if="service">
        <div class="rounded-xl border p-4"
            :class="due.overdue
                ? 'border-error-200 bg-error-50/70 dark:border-error-500/30 dark:bg-error-500/10'
                : (due.due
                    ? 'border-warning-200 bg-warning-50/70 dark:border-warning-500/30 dark:bg-warning-500/10'
                    : 'border-themed')">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 shrink-0"
                    :class="due.overdue ? 'text-error-500' : (due.due ? 'text-warning-600' : 'text-success-600')">
                    <x-ui.icon-dyn expr="due.overdue ? 'alert-triangle' : (due.due ? 'clock' : 'check-circle')"
                        :names="['alert-triangle', 'clock', 'check-circle']" :size="20" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-heading"
                        x-text="due.overdue ? $t('maintenance.planOverdue') : (due.due ? $t('maintenance.planDue') : $t('maintenance.planOk'))"></p>
                    <p class="mt-0.5 text-xs text-muted"
                        x-text="$t('maintenance.planItem', { item: $t('maintenanceItems.' + service.item) })"></p>

                    <dl class="mt-3 grid gap-3 sm:grid-cols-2">
                        <div class="min-w-0 rounded-lg border px-3 py-2"
                            :class="kmFired ? 'border-warning-300 dark:border-warning-500/40' : 'border-themed'">
                            <dt class="flex items-center gap-1.5 text-xs text-muted">
                                <x-icon name="gauge" :size="13" />
                                <span x-text="$t('maintenance.byKm')"></span>
                            </dt>
                            <dd class="mt-1 text-sm font-medium text-heading"
                                x-text="service.nextKm !== null ? $km(service.nextKm) : '—'"></dd>
                            <template x-if="due.kmLeft !== null">
                                <dd class="mt-0.5 text-xs"
                                    :class="due.kmLeft < 0 ? 'text-error-500' : (kmFired ? 'text-warning-600' : 'text-muted')"
                                    x-text="due.kmLeft < 0
                                        ? $t('alerts.kmOverdue', { count: -due.kmLeft })
                                        : $t('alerts.kmLeft', { count: due.kmLeft })"></dd>
                            </template>
                        </div>

                        <div class="min-w-0 rounded-lg border px-3 py-2"
                            :class="dateFired ? 'border-warning-300 dark:border-warning-500/40' : 'border-themed'">
                            <dt class="flex items-center gap-1.5 text-xs text-muted">
                                <x-icon name="calendar" :size="13" />
                                <span x-text="$t('maintenance.byDate')"></span>
                            </dt>
                            <dd class="mt-1 text-sm font-medium text-heading"
                                x-text="service.nextAt ? $date(service.nextAt) : '—'"></dd>
                            <template x-if="due.daysLeft !== null">
                                <dd class="mt-0.5 text-xs"
                                    :class="due.daysLeft < 0 ? 'text-error-500' : (dateFired ? 'text-warning-600' : 'text-muted')"
                                    x-text="due.daysLeft < 0
                                        ? $t('alerts.daysOverdue', { count: -due.daysLeft })
                                        : (due.daysLeft === 0 ? $t('alerts.today') : $t('alerts.daysLeft', { count: due.daysLeft }))"></dd>
                            </template>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </template>
</div>
