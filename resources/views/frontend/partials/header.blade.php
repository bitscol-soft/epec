@php
    $set = collect($settings ?? [])->keyBy('option');
    $phone1 = optional($set->get('phone-1'))->value ?? '';
    $email = optional($set->get('email'))->value ?? '';
    $facebook = optional($set->get('facebook'))->value ?? '#';
    $linkedin = optional($set->get('linkedin'))->value ?? optional($set->get('linedin'))->value ?? '#';
    $whatsappRaw = optional($set->get('whatsapp-number'))->value ?? optional($set->get('whatsapp'))->value ?? '';
    $whatsapp = preg_replace('/\D/', '', (string) ($whatsappRaw ?: ''));
    $ecomUrl = optional($set->get('ecommerce-url'))->value ?? 'https://steel-bazar.com/';
    $logoPath = optional($set->get('header-logo'))->value ?: 'uploads/setting/logo.png';
    $logoUrl = \Illuminate\Support\Str::startsWith($logoPath, ['http://', 'https://', '//']) ? $logoPath : asset($logoPath);
    $featuredProject = \App\Models\Project::with(['phase', 'location'])
        ->whereHas('phase', function ($q) { $q->where('name', 'like', '%complete%'); })
        ->latest()->first()
        ?? \App\Models\Project::with(['phase', 'location'])->latest()->first();
@endphp

{{-- Topbar --}}
<div class="topbar">
    <div class="wrap">
        <div class="topbar-left">
            @if($phone1)<a href="tel:{{ preg_replace('/\s+/', '', $phone1) }}">☎ {{ $phone1 }}</a>@endif
            @if($email)<a class="tb-mail" href="mailto:{{ $email }}">✉ {{ $email }}</a>@endif
            <span class="loc">Uttara, Dhaka — Bangladesh</span>
        </div>
        <div class="topbar-right">
            <a class="soc-txt" href="{{ $facebook }}" target="_blank" rel="noopener" aria-label="Facebook">Facebook</a>
            <a class="soc-txt" href="{{ $linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn">LinkedIn</a>
            @if($whatsapp)<a class="soc-txt" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp">WhatsApp</a>@endif
            <a class="ecom-btn" href="{{ $ecomUrl }}" target="_blank" rel="noopener">Visit Ecommerce ↗</a>
        </div>
    </div>
</div>

{{-- Header --}}
<header class="site-header" id="siteHeader">
    <div class="wrap header-in">
        <a class="logo" href="{{ route('home') }}" aria-label="EPEC home">
            @if(optional($set->get('header-logo'))->value)
                <img class="logo-img" src="{{ $logoUrl }}" alt="EPEC Steel Buildings logo">
            @else
                <span class="logo-mark">E</span>
                <span><span class="logo-name">EPEC</span><span class="logo-sub" style="display:block">We Deliver · Since 2004</span></span>
            @endif
        </a>
        <nav class="main-nav" aria-label="Primary">
            <ul>
                <li><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="has-menu">
                    <a class="nav-link" href="{{ route('about.profile') }}">About <span class="chev">▾</span></a>
                    <div class="dropdown">
                        @forelse($abouts ?? [] as $about)
                            <a href="{{ route('page.show', $about->slug) }}">{{ $about->title }}</a>
                        @empty
                            <a href="{{ route('about.profile') }}">Company Profile</a>
                            <a href="{{ route('about.mission') }}">Mission, Vision &amp; Values</a>
                            <a href="{{ route('about.md') }}">Message from the MD</a>
                            <a href="{{ route('about.leadership') }}">Leadership &amp; Team</a>
                            <a href="{{ route('about.board') }}">Board of Directors</a>
                            <a href="{{ route('about.awards') }}">Awards &amp; Certifications</a>
                        @endforelse
                    </div>
                </li>
                <li class="has-menu">
                    <a class="nav-link" href="{{ route('home') }}#services">Services <span class="chev">▾</span></a>
                    <div class="dropdown">
                        <a href="{{ route('service.show', 'steel-building') }}">EPEC Steel Building</a>
<a href="{{ route('service.show', 'construction-management') }}">Construction Management</a>
<a href="{{ route('service.show', 'real-estate') }}">EPEC Real Estate Ltd</a>
<a href="{{ route('service.show', 'design-studio') }}">EPEC Design Studio</a>
<a href="{{ route('service.show', 'trading') }}">Trading & E-Commerce</a>
<a href="{{ route('service.show', 'fabricated-steel-supply') }}">Fabricated Steel Supply</a>
<a href="{{ route('service.show', 'construction-components-export') }}">Construction Components Export</a>
<a href="{{ route('service.show', 'project-site-coordination') }}">Project & Site Coordination</a>
<a href="{{ route('service.show', 'industrial-steel-solutions') }}">Industrial Steel Solutions</a>
                            <a href="{{ route('home') }}#services">All Services</a>
                    </div>
                </li>
                <li class="has-menu has-mega">
                    <a class="nav-link {{ request()->routeIs('frontend.projects', 'frontend.project.*') ? 'active' : '' }}" href="{{ route('frontend.projects') }}">Projects <span class="chev">▾</span></a>
                    <div class="dropdown mega">
                        <div class="mega-main">
                            @if($featuredProject)
                                <a class="mega-feature" href="{{ route('frontend.project.showBySlug', $featuredProject) }}" aria-label="Featured project: {{ $featuredProject->title }}">
                                    <img src="{{ asset($featuredProject->banner) }}" alt="{{ $featuredProject->title }}" loading="lazy">
                                    <span class="mega-feature-txt">
                                        <span class="mf-kicker">Featured Project</span>
                                        <span class="mf-title">{{ $featuredProject->title }}</span>
                                        <span class="mf-loc">{{ optional($featuredProject->location)->name }} · {{ $featuredProject->building_size }} sqft</span>
                                        <span class="mf-cta">View Project →</span>
                                    </span>
                                </a>
                            @endif
                            <div class="mega-grid">
                                <div><h5>By Phase</h5>
                                    @foreach($phases ?? [] as $phase)<a href="{{ route('frontend.projects', ['phase' => $phase->id]) }}">{{ $phase->name }}</a>@endforeach
                                </div>
                                <div><h5>By Category</h5>
                                    @foreach($categories ?? [] as $category)<a href="{{ route('frontend.projects', ['category' => $category->id]) }}">{{ $category->name }}</a>@endforeach
                                </div>
                                <div><h5>By Location</h5>
                                    @foreach($locations ?? [] as $location)<a href="{{ route('frontend.projects', ['location' => $location->id]) }}">{{ $location->name }}</a>@endforeach
                                </div>
                                <div><h5>By Type</h5>
                                    @foreach($types ?? [] as $type)<a href="{{ route('frontend.projects', ['type' => $type->id]) }}">{{ $type->name }}</a>@endforeach
                                </div>
                            </div>
                        </div>
                        <div class="mega-foot">
                            <span>Can't find your project type? Tell us what you're planning.</span>
                            <span>
                                @if($phone1)<a href="tel:{{ preg_replace('/\s+/', '', $phone1) }}">☎ {{ $phone1 }}</a>@endif
                                <a class="mega-foot-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
                            </span>
                        </div>
                    </div>
                </li>
                <li class="has-menu">
                    <a class="nav-link" href="{{ route('home') }}#units">Sister Concerns <span class="chev">▾</span></a>
                    <div class="dropdown">
                        @forelse($sisterItems ?? [] as $sisterItem)
                            <a href="{{ route('concern.show', $sisterItem->slug) }}">{{ $sisterItem->title }}</a>
                        @empty
                            <a href="{{ route('home') }}#units">Our Business Units</a>
                        @endforelse
                    </div>
                </li>
                <li><a class="nav-link {{ request()->routeIs('gallery.index') ? 'active' : '' }}" href="{{ route('gallery.index') }}">Gallery</a></li>
                <li><a class="nav-link {{ request()->routeIs('contact.index') ? 'active' : '' }}" href="{{ route('contact.index') }}">Contact</a></li>
            </ul>
        </nav>
        <button class="theme-toggle lang-toggle" id="langToggle" type="button" aria-label="Switch language">EN | বাংলা</button>
    <button class="theme-toggle" id="searchBtn" type="button" aria-label="Search the site" title="Search">⌕</button>
    <button class="theme-toggle" id="themeToggle" type="button" aria-pressed="false" aria-label="Switch to dark theme" title="Toggle dark / light theme">
            <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke-width="2" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 119.5 3.5a7 7 0 0011 11z"/></svg>
            <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            <span class="theme-toggle-lbl" id="themeLbl">Dark</span>
        </button>
        <a class="btn btn-cta btn-sm header-cta" href="{{ route('quotation.index') }}">Get a Quotation</a>
        <button class="menu-btn" id="menuBtn" aria-label="Open menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
    <div class="site-search" id="siteSearch" hidden>
        <div class="search-panel" role="search" aria-label="Site search">
            <form method="GET" action="{{ route('search') }}" class="search-box">
                <span class="search-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></span>
                <input type="search" id="siteSearchInput" name="q" placeholder="Search projects, services, pages…" aria-label="Site search">
                <button type="button" class="search-close" id="siteSearchClose" aria-label="Close search">✕</button>
            </form>
            <div class="search-chips"><span>Popular:</span>
                <a class="search-chip" href="{{ route('search', ['q' => 'Mirsharai']) }}">Mirsharai</a>
                <a class="search-chip" href="{{ route('search', ['q' => 'steel building']) }}">Steel building</a>
                <a class="search-chip" href="{{ route('search', ['q' => 'quotation']) }}">Quotation</a>
                <a class="search-chip" href="{{ route('search', ['q' => 'AK Khan']) }}">AK Khan</a>
            </div>
            <p class="search-hint">Press Enter to search the full index · Esc to close</p>
        </div>
    </div>
</header>

{{-- Mobile drawer (≤1150px) --}}
<div class="drawer-overlay" id="drawerOverlay"></div>
<aside class="m-drawer" id="mobileDrawer" aria-label="Mobile navigation" aria-hidden="true">
    <div class="m-drawer-head">
        <a class="logo" href="{{ route('home') }}" aria-label="EPEC home">
            @if(optional($set->get('header-logo'))->value)
                <img class="logo-img" src="{{ $logoUrl }}" alt="EPEC Steel Buildings logo">
            @else
                <span class="logo-mark">E</span>
                <span><span class="logo-name">EPEC</span><span class="logo-sub" style="display:block">We Deliver · Since 2004</span></span>
            @endif
        </a>
        <button class="drawer-close" id="drawerClose" type="button" aria-label="Close menu">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>
    <nav class="m-nav" aria-label="Mobile">
        <a class="m-link" href="{{ route('home') }}">Home</a>
        <div class="m-acc">
            <button class="m-acc-head" type="button" aria-expanded="false">About <span class="m-chev">▾</span></button>
            <div class="m-acc-body"><div class="m-acc-inner">
                @forelse($abouts ?? [] as $about)<a class="m-sub-link" href="{{ route('page.show', $about->slug) }}">{{ $about->title }}</a>@empty<a class="m-sub-link" href="{{ route('about.profile') }}">Company Profile</a><a class="m-sub-link" href="{{ route('about.mission') }}">Mission, Vision &amp; Values</a><a class="m-sub-link" href="{{ route('about.md') }}">Message from the MD</a><a class="m-sub-link" href="{{ route('about.leadership') }}">Leadership &amp; Team</a><a class="m-sub-link" href="{{ route('about.awards') }}">Awards &amp; Certifications</a><a class="m-sub-link" href="{{ route('about.board') }}">Board of Directors</a>@endforelse
            </div></div>
        </div>
        <div class="m-acc">
            <button class="m-acc-head" type="button" aria-expanded="false">Services <span class="m-chev">▾</span></button>
            <div class="m-acc-body"><div class="m-acc-inner">
                <a class="m-sub-link" href="{{ route('service.show', 'steel-building') }}">EPEC Steel Building</a><a class="m-sub-link" href="{{ route('service.show', 'construction-management') }}">Construction Management</a><a class="m-sub-link" href="{{ route('service.show', 'real-estate') }}">EPEC Real Estate Ltd</a><a class="m-sub-link" href="{{ route('service.show', 'design-studio') }}">EPEC Design Studio</a><a class="m-sub-link" href="{{ route('service.show', 'trading') }}">Trading & E-Commerce</a><a class="m-sub-link" href="{{ route('service.show', 'fabricated-steel-supply') }}">Fabricated Steel Supply</a><a class="m-sub-link" href="{{ route('service.show', 'construction-components-export') }}">Construction Components Export</a><a class="m-sub-link" href="{{ route('service.show', 'project-site-coordination') }}">Project & Site Coordination</a><a class="m-sub-link" href="{{ route('service.show', 'industrial-steel-solutions') }}">Industrial Steel Solutions</a>
            </div></div>
        </div>
        <div class="m-acc">
            <button class="m-acc-head" type="button" aria-expanded="false">Projects <span class="m-chev">▾</span></button>
            <div class="m-acc-body"><div class="m-acc-inner">
                <p class="m-group">By Phase</p>
                <div class="m-chips seg">@foreach($phases ?? [] as $phase)<a href="{{ route('frontend.projects', ['phase' => $phase->id]) }}">{{ $phase->name }}</a>@endforeach</div>
                <p class="m-group">By Category</p>
                <div class="m-chips">@foreach($categories ?? [] as $category)<a href="{{ route('frontend.projects', ['category' => $category->id]) }}">{{ $category->name }}</a>@endforeach</div>
                <p class="m-group">By Location</p>
                <div class="m-chips">@foreach($locations ?? [] as $location)<a href="{{ route('frontend.projects', ['location' => $location->id]) }}">{{ $location->name }}</a>@endforeach</div>
                <p class="m-group">By Type</p>
                <div class="m-chips">@foreach($types ?? [] as $type)<a href="{{ route('frontend.projects', ['type' => $type->id]) }}">{{ $type->name }}</a>@endforeach</div>
                <a class="m-proj-all" href="{{ route('frontend.projects') }}">See All Projects →</a>
            </div></div>
        </div>
        <div class="m-acc">
            <button class="m-acc-head" type="button" aria-expanded="false">Sister Concerns <span class="m-chev">▾</span></button>
            <div class="m-acc-body"><div class="m-acc-inner">
                @forelse($sisterItems ?? [] as $sisterItem)<a class="m-sub-link" href="{{ route('concern.show', $sisterItem->slug) }}">{{ $sisterItem->title }}</a>@empty<a class="m-sub-link" href="{{ route('home') }}#units">Our Business Units</a>@endforelse
            </div></div>
        </div>
        <a class="m-link" href="{{ route('gallery.index') }}">Gallery</a>
        <a class="m-link" href="{{ route('contact.index') }}">Contact</a>
    </nav>
    <div class="m-drawer-foot">
        <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
        <div class="m-foot-row">
            @if($phone1)<a class="btn btn-outline btn-sm" href="tel:{{ preg_replace('/\s+/', '', $phone1) }}">☎ Call Office</a>@endif
            @if($whatsapp)<a class="btn btn-outline btn-sm" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">WhatsApp</a>@endif
        </div>
        <a class="m-ecom" href="{{ $ecomUrl }}" target="_blank" rel="noopener">Visit Ecommerce — Steel Bazar ↗</a>
        @if($email)<p class="m-foot-note">{{ $email }} · Uttara, Dhaka</p>@endif
    </div>
</aside>
