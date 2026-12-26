<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#0E2E50">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <script>
        /* Theme init (pre-paint, no flash): stored choice → OS preference → light */
        (function(){try{var t=localStorage.getItem("epec-theme");if(!t){t=window.matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light";}document.documentElement.setAttribute("data-theme",t);}catch(e){document.documentElement.setAttribute("data-theme","light");}})();
    </script>
    @stack('seo')
    <meta name="analytics-id" content="{{ optional(\App\Models\Setting::where('option', 'google-analytics-id')->first())->value ?: env('GA_MEASUREMENT_ID', '') }}">
    @stack('schema')
    @php
        $faviconRow = \App\Models\Setting::where('option', 'favicon')->first()
            ?? \App\Models\Setting::where('option', 'header-logo')->first();
        $faviconPath = optional($faviconRow)->value ?: 'assets/frontend/img/favicon.ico';
        $waRow = \App\Models\Setting::whereIn('option', ['whatsapp', 'whatsapp-number'])->first();
        $waNumber = $waRow ? preg_replace('/\D/', '', $waRow->value) : '';
        $phoneRow = \App\Models\Setting::where('option', 'phone-1')->first();
        $callNumber = optional($phoneRow)->value ?: '';
    @endphp
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"EPEC","legalName":"Environmental Protection Engineering & Consultants Ltd","url":"{{ url("/") }}","email":"info@epec.com.bd","telephone":"{{ $callNumber ?: '+880-1713-009928' }}","address":{"@type":"PostalAddress","addressLocality":"Uttara, Dhaka","addressCountry":"BD"}}</script>
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebSite","name":"EPEC — Steel Building & Construction, Bangladesh","url":"{{ url("/") }}","publisher":{"@type":"Organization","name":"EPEC"}}</script>
    <link rel="icon" href="{{ asset($faviconPath) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/frontend.css', 'resources/js/frontend.js'])
    @stack('css')
    <script>if('serviceWorker' in navigator){window.addEventListener('load',function(){navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function(){});});}</script>
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>

    @include('frontend.partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('frontend.partials.footer')
    @include('frontend.partials.global-modal')

    {{-- Mobile sticky action bar (≤820px, CSS-driven) --}}
    <nav class="mobile-bar" aria-label="Quick actions">
        <a href="tel:{{ $callNumber }}">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>Call Now
        </a>
        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 12a9 9 0 10-16.6 4.9L3 21l4.2-1.3A9 9 0 0021 12z"/></svg>WhatsApp
        </a>
        <a class="mb-cta" href="{{ route('quotation.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 3h14v12H9l-5 4V3z"/></svg>Get Quotation
        </a>
    </nav>

    <script>
        /* Theme toggle — single binding, dataset-guarded against double-fire */
        (function () {
            var btn = document.getElementById("themeToggle");
            if (!btn || btn.dataset.themeBound) return;
            btn.dataset.themeBound = "1";
            var lbl = document.getElementById("themeLbl");
            function sync() {
                var dark = document.documentElement.getAttribute("data-theme") === "dark";
                btn.setAttribute("aria-pressed", String(dark));
                btn.setAttribute("aria-label", dark ? "Switch to light theme" : "Switch to dark theme");
                if (lbl) lbl.textContent = dark ? "Light" : "Dark";
            }
            btn.addEventListener("click", function () {
                var root = document.documentElement;
                var next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
                root.classList.add("theming");
                root.setAttribute("data-theme", next);
                try { localStorage.setItem("epec-theme", next); } catch (e) {}
                sync();
                setTimeout(function () { root.classList.remove("theming"); }, 400);
            });
            sync();
        })();
    </script>
    @stack('js')
</body>
</html>
