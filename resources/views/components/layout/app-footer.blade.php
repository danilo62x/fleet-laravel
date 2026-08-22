{{-- Rodapé da operação — porte de components/layout/AppFooter.tsx. --}}
<footer class="surface-header border-t px-4 py-4 md:px-6 2xl:px-10">
    <div class="flex flex-col items-start justify-between gap-2 sm:flex-row sm:items-center">
        <p class="text-xs text-muted" x-text="'© {{ date('Y') }} ' + $t('brand') + '. ' + $t('landing.footer.rights')"></p>
        <div class="flex items-center gap-4 text-xs text-muted">
            <a href="{{ url('/recursos') }}" class="hover:text-brand-500" x-text="$t('nav.features')"></a>
            <a href="{{ url('/precos') }}" class="hover:text-brand-500" x-text="$t('nav.pricing')"></a>
            <a href="#" class="hover:text-brand-500" x-text="$t('landing.footer.privacy')"></a>
        </div>
    </div>
</footer>
