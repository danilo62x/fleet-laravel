{{-- Rodapé do site público — porte de components/layout/PublicFooter.tsx. --}}
@php
    $links = [
        ['href' => url('/'), 'key' => 'nav.home'],
        ['href' => url('/recursos'), 'key' => 'nav.features'],
        ['href' => url('/frota'), 'key' => 'nav.fleet'],
        ['href' => url('/precos'), 'key' => 'nav.pricing'],
        ['href' => url('/contato'), 'key' => 'nav.contact'],
    ];
    $socials = ['github', 'slack', 'globe'];
@endphp
<footer class="surface-card border-t border-themed">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row">
            <div class="max-w-sm min-w-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="truck" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('landing.footer.tagline')"></p>
            </div>
            <div class="flex min-w-0 flex-wrap gap-x-10 gap-y-2 text-sm">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}" class="text-muted transition hover:text-brand-600"
                        x-text="$t('{{ $link['key'] }}')"></a>
                @endforeach
            </div>
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted" x-text="'© {{ date('Y') }} ' + $t('brand') + '. ' + $t('landing.footer.rights')"></p>
            <div class="flex items-center gap-3">
                @foreach ($socials as $social)
                    <a href="#" aria-label="{{ $social }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon :name="$social" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
