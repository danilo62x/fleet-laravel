{{-- <head> compartilhado + bootstrap de window.FL para todos os layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Rodagem — Gestão de frota</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Dados canônicos compartilhados com os stores do Alpine
    // (espelha fleet/react src/data + src/stores).
    window.FL = {
        vehicles: @json(\App\Support\FlData::vehicles()),
        drivers: @json(\App\Support\FlData::drivers()),
        trips: @json(\App\Support\FlData::trips()),
        maintenances: @json(\App\Support\FlData::maintenances()),
        fuels: @json(\App\Support\FlData::fuels()),
        fines: @json(\App\Support\FlData::fines()),
        company: @json(\App\Support\FlData::COMPANY),
        alerts: @json(\App\Support\FlData::ALERTS),
        testimonials: @json(\App\Support\FlData::testimonials()),
        plans: @json(\App\Support\FlData::plans()),
        kindShowcase: @json(\App\Support\FlData::kindShowcase()),
        kindProfile: @json(\App\Support\FlData::KIND_PROFILE),
        checklistOut: @json(\App\Support\FlData::CHECKLIST_OUT),
        checklistIn: @json(\App\Support\FlData::CHECKLIST_IN),
        cargoKinds: @json(\App\Support\FlData::CARGO_KINDS),
        preventiveItems: @json(\App\Support\FlData::PREVENTIVE_ITEMS),
        correctiveItems: @json(\App\Support\FlData::CORRECTIVE_ITEMS),
        kinds: @json(\App\Support\FlData::KINDS),
        states: @json(\App\Support\FlData::STATES),
        orderStatuses: @json(\App\Support\FlData::ORDER_STATUSES),
        fineStatuses: @json(\App\Support\FlData::FINE_STATUSES),
        licenseKinds: @json(\App\Support\FlData::LICENSE_KINDS),
        periods: @json(\App\Support\FlData::PERIODS),
        workshops: @json(\App\Support\FlData::WORKSHOPS),
        stations: @json(\App\Support\FlData::STATIONS),
        pointsLimit: {{ \App\Support\FlData::POINTS_LIMIT }},
        user: @json(session('user')),
        demo: { email: @json(\App\Support\MockUsers::DEMO_EMAIL), password: @json(\App\Support\MockUsers::DEMO_PASSWORD) },
    };
</script>
@stack('head')
