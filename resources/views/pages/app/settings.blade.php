{{-- Porte de src/pages/app/SettingsPage.tsx.

     A aba de alertas é a que muda o comportamento do resto do sistema: os dois
     números (km e dias) decidem quando uma pendência aparece no painel e no
     sino, e a prévia recalcula na hora. --}}
@php
    $tabs = [
        ['label' => "\$t('settings.tabs.profile')", 'icon' => 'user'],
        ['label' => "\$t('settings.tabs.company')", 'icon' => 'building'],
        ['label' => "\$t('settings.tabs.alerts')", 'icon' => 'bell'],
        ['label' => "\$t('settings.tabs.appearance')", 'icon' => 'sun'],
    ];
    $companyFields = [
        ['field' => 'name', 'key' => 'settings.company.name'],
        ['field' => 'cnpj', 'key' => 'settings.company.cnpj'],
        ['field' => 'phone', 'key' => 'settings.company.phone'],
        ['field' => 'email', 'key' => 'settings.company.email'],
        ['field' => 'address', 'key' => 'settings.company.address'],
    ];
    $control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="$t('settings.title')" subtitle="$t('settings.subtitle')" />

        <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <x-ui.tabs :tabs="$tabs" model="tab" />

            {{-- ---- Perfil ---- --}}
            <form x-show="tab === 0" class="mt-6 max-w-xl space-y-4" @submit.prevent="saveProfile()">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="s-name"
                        x-text="$t('settings.profile.name')"></label>
                    <input id="s-name" x-model="profile.name" class="{{ $control }}" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="s-email"
                        x-text="$t('settings.profile.email')"></label>
                    <input id="s-email" type="email" x-model="profile.email" class="{{ $control }}" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="s-role"
                        x-text="$t('settings.profile.role')"></label>
                    <input id="s-role" x-model="profile.role" class="{{ $control }}" />
                </div>
                <button type="submit"
                    class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </form>

            {{-- ---- Empresa: cada campo grava no store na hora. ---- --}}
            <form x-show="tab === 1" class="mt-6 max-w-xl space-y-4"
                @submit.prevent="$store.ui.notifySuccess($t('settings.saved'))">
                @foreach ($companyFields as $field)
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" for="c-{{ $field['field'] }}"
                            x-text="$t('{{ $field['key'] }}')"></label>
                        <input id="c-{{ $field['field'] }}" :value="$store.fleet.company.{{ $field['field'] }}"
                            @input="$store.fleet.updateCompany({ {{ $field['field'] }}: $event.target.value })"
                            class="{{ $control }}" />
                    </div>
                @endforeach
                <button type="submit"
                    class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </form>

            {{-- ---- Alertas ---- --}}
            <div x-show="tab === 2" class="mt-6 max-w-xl space-y-5">
                <p class="text-sm text-muted" x-text="$t('settings.alerts.intro')"></p>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="a-km"
                        x-text="$t('settings.alerts.km')"></label>
                    <input id="a-km" type="number" min="100" step="100" :value="$store.fleet.alerts.km"
                        @input="$store.fleet.updateAlerts({ km: Number($event.target.value) || 0 })"
                        class="{{ $control }}" />
                    <p class="mt-1 text-xs text-muted" x-text="$t('settings.alerts.kmHint')"></p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" for="a-days"
                        x-text="$t('settings.alerts.days')"></label>
                    <input id="a-days" type="number" min="1" step="1" :value="$store.fleet.alerts.days"
                        @input="$store.fleet.updateAlerts({ days: Number($event.target.value) || 0 })"
                        class="{{ $control }}" />
                    <p class="mt-1 text-xs text-muted" x-text="$t('settings.alerts.daysHint')"></p>
                </div>

                {{-- Prévia: recalcula o painel inteiro com os números digitados. --}}
                <div class="rounded-xl border border-themed p-4">
                    <p class="flex items-start gap-2 text-sm text-body">
                        <x-icon name="bell" :size="16" class="mt-0.5 shrink-0 text-brand-500" />
                        <span class="min-w-0"
                            x-text="$t('settings.alerts.preview', { count: $store.fleet.pendencies.length })"></span>
                    </p>
                </div>
            </div>

            {{-- ---- Aparência ---- --}}
            <div x-show="tab === 3" class="mt-6 max-w-xl space-y-5">
                <div class="flex items-center justify-between gap-4 rounded-xl border border-themed p-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.appearance.dark')"></p>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.appearance.darkHint')"></p>
                    </div>
                    <x-ui.switch-toggle checked="$store.ui.darkMode"
                        change="$store.ui.setDarkMode(!$store.ui.darkMode)" />
                </div>

                <div class="rounded-xl border border-themed p-4">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.appearance.language')"></p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <template x-for="lang in $store.ui.languages" :key="lang.code">
                            <button type="button" @click="$store.ui.setLang(lang.code)"
                                class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-sm transition"
                                :class="$store.ui.lang === lang.code
                                    ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                                    : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                                <span aria-hidden="true" x-text="lang.flag"></span>
                                <span x-text="lang.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="rounded-xl border border-themed p-4">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.appearance.cookies')"></p>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.appearance.cookiesHint')"></p>
                    <button type="button" @click="$store.ui.openCookieBanner()"
                        class="mt-3 rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('settings.appearance.reviewCookies')"></button>
                </div>

                <div class="rounded-xl border border-error-200 p-4 dark:border-error-500/30">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.reset.title')"></p>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.reset.desc')"></p>
                    <button type="button"
                        @click="$store.fleet.reset(); $store.ui.notifySuccess($t('settings.reset.done'))"
                        class="mt-3 inline-flex items-center gap-2 rounded-lg border border-error-300 px-4 py-2 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/40 dark:hover:bg-error-500/10">
                        <x-icon name="refresh-cw" :size="15" />
                        <span x-text="$t('settings.reset.action')"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- O aviso de cookies também vive na área logada, para o botão de rever
             ter efeito visível. --}}
        <x-ui.cookie-banner />
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    profile: {
                        name: $store.auth.user?.name ?? '',
                        email: $store.auth.user?.email ?? '',
                        role: $store.auth.user?.role ?? '',
                    },
                    saveProfile() {
                        $store.auth.updateProfile({ ...this.profile });
                        $store.ui.notifySuccess($t('settings.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
