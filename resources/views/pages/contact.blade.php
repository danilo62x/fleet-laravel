{{-- Porte de src/pages/public/ContactPage.tsx.
     O formulário é validado no cliente com as mesmas regras do Yup do React:
     obrigatórios, e-mail, mínimo de caracteres e aceite. --}}
@php
    $company = \App\Support\FlData::COMPANY;
    $channels = [
        ['icon' => 'mail', 'labelKey' => 'contact.channels.email', 'value' => $company['email']],
        ['icon' => 'phone', 'labelKey' => 'contact.channels.phone', 'value' => $company['phone']],
        ['icon' => 'map-pin', 'labelKey' => 'contact.channels.address', 'value' => $company['address']],
    ];
    $sizes = ['ate10', 'ate40', 'ate150', 'acima150'];
    $control = 'focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted';
@endphp
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" x-data="contactPage()">
        <header class="max-w-2xl">
            <p class="text-sm font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('contact.eyebrow')"></p>
            <h1 class="mt-2 text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </header>

        <div class="mt-10 grid gap-8 lg:grid-cols-5">
            <div class="min-w-0 lg:col-span-3">
                <div class="surface-card rounded-2xl border border-themed p-6 shadow-theme-sm md:p-8">
                    <form class="space-y-5" @submit.prevent="submit()" novalidate>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="min-w-0">
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="contact-name"
                                    x-text="$t('contact.form.name')"></label>
                                <input id="contact-name" x-model="values.name" @blur="touch('name')"
                                    placeholder="Vitor Camargo" class="{{ $control }}"
                                    :class="error('name') ? 'border-error-400' : 'border-themed'" />
                                <template x-if="error('name')">
                                    <p class="mt-1 text-xs text-error-500" x-text="error('name')"></p>
                                </template>
                            </div>
                            <div class="min-w-0">
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="contact-company"
                                    x-text="$t('contact.form.company')"></label>
                                <input id="contact-company" x-model="values.company" @blur="touch('company')"
                                    placeholder="{{ $company['name'] }}" class="{{ $control }}"
                                    :class="error('company') ? 'border-error-400' : 'border-themed'" />
                                <template x-if="error('company')">
                                    <p class="mt-1 text-xs text-error-500" x-text="error('company')"></p>
                                </template>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="min-w-0">
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="contact-email"
                                    x-text="$t('contact.form.email')"></label>
                                <input id="contact-email" type="email" x-model="values.email" @blur="touch('email')"
                                    placeholder="{{ $company['email'] }}" class="{{ $control }}"
                                    :class="error('email') ? 'border-error-400' : 'border-themed'" />
                                <template x-if="error('email')">
                                    <p class="mt-1 text-xs text-error-500" x-text="error('email')"></p>
                                </template>
                            </div>
                            <div class="min-w-0">
                                <label class="mb-1.5 block text-sm font-medium text-heading" for="contact-phone"
                                    x-text="$t('contact.form.phone')"></label>
                                <input id="contact-phone" x-model="values.phone" @blur="touch('phone')"
                                    placeholder="{{ $company['phone'] }}" class="{{ $control }}"
                                    :class="error('phone') ? 'border-error-400' : 'border-themed'" />
                                <template x-if="error('phone')">
                                    <p class="mt-1 text-xs text-error-500" x-text="error('phone')"></p>
                                </template>
                            </div>
                        </div>

                        <div class="min-w-0">
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="contact-size"
                                x-text="$t('contact.form.size')"></label>
                            <select id="contact-size" x-model="values.size" @blur="touch('size')" class="{{ $control }}"
                                :class="error('size') ? 'border-error-400' : 'border-themed'">
                                <option value="" x-text="$t('contact.form.sizePlaceholder')"></option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size }}" x-text="$t('contact.sizes.{{ $size }}')"></option>
                                @endforeach
                            </select>
                            <template x-if="error('size')">
                                <p class="mt-1 text-xs text-error-500" x-text="error('size')"></p>
                            </template>
                            <template x-if="!error('size')">
                                <p class="mt-1 text-xs text-muted" x-text="$t('contact.form.sizeHint')"></p>
                            </template>
                        </div>

                        <div class="min-w-0">
                            <label class="mb-1.5 block text-sm font-medium text-heading" for="contact-message"
                                x-text="$t('contact.form.message')"></label>
                            <textarea id="contact-message" rows="5" x-model="values.message" @blur="touch('message')"
                                :placeholder="$t('contact.form.messagePlaceholder')" class="{{ $control }}"
                                :class="error('message') ? 'border-error-400' : 'border-themed'"></textarea>
                            <template x-if="error('message')">
                                <p class="mt-1 text-xs text-error-500" x-text="error('message')"></p>
                            </template>
                        </div>

                        <div class="min-w-0">
                            <label class="flex cursor-pointer items-start gap-2.5">
                                <input type="checkbox" x-model="values.accept" @change="touch('accept')"
                                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-themed accent-brand-500" />
                                <span class="min-w-0 text-sm text-body" x-text="$t('contact.form.accept')"></span>
                            </label>
                            <template x-if="error('accept')">
                                <p class="mt-1 text-xs text-error-500" x-text="error('accept')"></p>
                            </template>
                        </div>

                        <button type="submit"
                            class="focus-ring flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60 sm:w-auto sm:px-8">
                            <x-icon name="mail" :size="16" />
                            <span x-text="$t('contact.form.submit')"></span>
                        </button>
                    </form>
                </div>
            </div>

            <aside class="min-w-0 space-y-4 lg:col-span-2">
                @foreach ($channels as $channel)
                    <div class="surface-card flex items-start gap-3 rounded-2xl border p-5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon :name="$channel['icon']" :size="18" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-heading" x-text="$t('{{ $channel['labelKey'] }}')"></p>
                            <p class="mt-0.5 text-sm break-words text-muted">{{ $channel['value'] }}</p>
                        </div>
                    </div>
                @endforeach

                <div class="rounded-2xl border border-dashed border-themed p-5">
                    <h2 class="text-sm font-semibold text-heading" x-text="$t('contact.demoTitle')"></h2>
                    <p class="mt-1.5 text-sm text-muted" x-text="$t('contact.demoDesc')"></p>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function contactPage() {
                return {
                    values: { name: '', company: '', email: '', phone: '', size: '', message: '', accept: false },
                    touched: {},
                    submitted: false,
                    /** Mesmas regras do schema Yup do React. */
                    get errors() {
                        const v = this.values;
                        const out = {};
                        if (!v.name.trim()) out.name = $t('validation.required');
                        if (!v.company.trim()) out.company = $t('validation.required');
                        if (!v.email.trim()) out.email = $t('validation.required');
                        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.email)) out.email = $t('validation.email');
                        if (!v.phone.trim()) out.phone = $t('validation.required');
                        else if (v.phone.trim().length < 8) out.phone = $t('validation.min', { count: 8 });
                        if (!v.size) out.size = $t('validation.required');
                        if (!v.message.trim()) out.message = $t('validation.required');
                        else if (v.message.trim().length < 10) out.message = $t('validation.min', { count: 10 });
                        if (!v.accept) out.accept = $t('validation.accept');
                        return out;
                    },
                    touch(field) {
                        this.touched[field] = true;
                    },
                    /** Só mostra o erro depois que o campo foi tocado ou o envio tentado. */
                    error(field) {
                        if (!this.submitted && !this.touched[field]) return '';
                        return this.errors[field] || '';
                    },
                    submit() {
                        this.submitted = true;
                        if (Object.keys(this.errors).length > 0) return;
                        $store.ui.notifySuccess($t('contact.success'));
                        this.values = { name: '', company: '', email: '', phone: '', size: '', message: '', accept: false };
                        this.touched = {};
                        this.submitted = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
