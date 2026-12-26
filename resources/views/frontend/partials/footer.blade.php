@php
    $set = collect($settings ?? [])->keyBy('option');
    $fAddress = optional($set->get('office-address'))->value ?? '';
    $fPhone1 = optional($set->get('phone-1'))->value ?? '';
    $fPhone2 = optional($set->get('phone-2'))->value ?? '';
    $fEmail = optional($set->get('email'))->value ?? '';
    $fEmail2 = optional($set->get('email2'))->value ?? '';
    $fFacebook = optional($set->get('facebook'))->value ?? '#';
    $fLinkedin = optional($set->get('linkedin'))->value ?? optional($set->get('linedin'))->value ?? '#';
    $fWhatsappRaw = optional($set->get('whatsapp-number'))->value ?? optional($set->get('whatsapp'))->value ?? '';
    $fWhatsapp = preg_replace('/\D/', '', (string) ($fWhatsappRaw ?: ''));
    $fLogo = optional($set->get('footer-logo'))->value ?: optional($set->get('header-logo'))->value;
    $fLogoUrl = $fLogo ? (\Illuminate\Support\Str::startsWith($fLogo, ['http://', 'https://', '//']) ? $fLogo : asset($fLogo)) : null;
    $fCopyright = optional($set->get('copy-right-text'))->value;
    $fMap = optional($set->get('google-location'))->value;
@endphp
<footer class="footer">
    <div class="wrap">
        <div class="footer-main">
            <div>
                <a class="logo" href="{{ route('home') }}" aria-label="EPEC home">
                    @if($fLogo)
                        <img class="logo-img" src="{{ $fLogoUrl }}" alt="EPEC Steel Buildings logo">
                    @else
                        <span class="logo-mark">E</span>
                        <span><span class="logo-name">EPEC</span><span class="logo-sub" style="display:block;color:#7E97B5">We Deliver · Since 2004</span></span>
                    @endif
                </a>
                <p class="about">Environmental Protection Engineering &amp; Consultants Ltd — steel buildings, construction management, real estate and design, delivered across Bangladesh.</p>
                <div class="socials">
                    <a href="{{ $fFacebook }}" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M13 21v-7h3l1-4h-4V8.2c0-.7.2-1.2 1.3-1.2H16V3.6C15.7 3.6 14.7 3.5 13.7 3.5c-2.4 0-3.7 1.4-3.7 4V10H7v4h3v7h3z"/></svg></a>
                    <a href="{{ $fLinkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24"><path d="M6.5 8.8H3.2V21h3.3V8.8zM4.8 3a2 2 0 100 4 2 2 0 000-4zM21 13.4c0-3.2-1.7-4.9-4.2-4.9-1.9 0-2.8 1-3.3 1.8V8.8H10l.1 12.2h3.4v-6.6c0-1.7.8-2.7 2.2-2.7 1.3 0 2 0.9 2 2.7V21H21v-7.6z"/></svg></a>
                    @if($fWhatsapp)<a href="https://wa.me/{{ $fWhatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm5.2 14.2c-.2.6-1.3 1.1-1.8 1.2-.5 0-1 .2-3.3-.7-2.8-1.1-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.2-.3.4-.1.7.1.3.7 1.2 1.6 1.9 1.1.9 2 1.2 2.3 1.3.3.1.5.1.6-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg></a>@endif
                </div>
            </div>
            <nav aria-label="Services"><h4>Services</h4>
                <ul>
                    @forelse($services ?? [] as $svcPage)
                        <li><a href="{{ route('page.show', $svcPage->slug) }}">{{ $svcPage->title }}</a></li>
                    @empty
                        <li><a href="{{ route('home') }}#services">Steel Building</a></li>
                        <li><a href="{{ route('home') }}#services">Construction Management</a></li>
                        <li><a href="{{ route('home') }}#services">Design Studio</a></li>
                    @endforelse
                </ul>
            </nav>
            <nav aria-label="Quick links"><h4>Quick Links</h4>
                <ul>
                    @foreach($items ?? [] as $pageItem)
                        <li><a href="{{ route('page.show', $pageItem->slug) }}">{{ $pageItem->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('frontend.projects') }}">Projects</a></li>
                    <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                    <li><a href="{{ route('news.index') }}">News</a></li>
                    <li><a href="{{ route('careers.index') }}">Careers</a></li>
                    <li><a href="{{ route('track.index') }}">Track Your RFQ</a></li>
                    <li><a href="{{ route('tender.index') }}">Tender &amp; BOQ</a></li>
                    <li><button type="button" class="foot-link" data-open-global>Global Offices</button></li>
                    <li><a href="{{ asset('downloads/epec-company-profile.pdf') }}" download>Company Profile (PDF)</a></li>
                    <li><a href="{{ route('quotation.index') }}">Get a Quotation</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact</a></li>
                </ul>
            </nav>
            <div><h4>Head Office</h4>
                <ul class="foot-contact">
                    @if($fAddress)<li><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>{{ $fAddress }}</span></li>@endif
                    @if($fPhone1)<li><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg><span><a href="tel:{{ preg_replace('/\s+/', '', $fPhone1) }}">{{ $fPhone1 }}</a>@if($fPhone2)<br><a href="tel:{{ preg_replace('/\s+/', '', $fPhone2) }}">{{ $fPhone2 }}</a>@endif</span></li>@endif
                    @if($fEmail)<li><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><span><a href="mailto:{{ $fEmail }}">{{ $fEmail }}</a>@if($fEmail2)<br><a href="mailto:{{ $fEmail2 }}">{{ $fEmail2 }}</a>@endif</span></li>@endif
                </ul>
                @if($fMap)
                    <div class="map-facade" style="min-height:150px;margin-top:16px" data-map-src="{{ $fMap }}"><div><p><b>Head Office</b></p><button type="button" class="btn btn-navy btn-sm" style="margin-top:10px">Load Map</button></div></div>
                @endif
            </div>
        </div>
        <div class="footer-bottom">
            <span>{!! $fCopyright ?: '© ' . date('Y') . ' EPEC — Environmental Protection Engineering & Consultants Ltd. All rights reserved.' !!}</span>
            <span>Developed &amp; Maintained by <a href="https://bitscol.com" target="_blank" rel="noopener">BITSCOL</a></span>
        </div>
    </div>
</footer>

<button type="button" class="to-top" id="toTop" aria-label="Back to top"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
<div class="wa-menu" id="waMenu">
    <div class="wa-menu-panel" id="waMenuPanel" hidden>
        <h4>Chat with EPEC</h4>
        <p>Fastest response on WhatsApp — pick a topic:</p>
        <a class="wa-opt" href="https://wa.me/{{ $fWhatsapp ?: '8801713009928' }}?text=Hello%20EPEC%2C%20I%20want%20a%20price%20estimate%20for%20a%20steel%20building."><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="7" width="18" height="10" rx="2"/><circle cx="12" cy="12" r="2.6"/></svg>Steel building price<span class="arr">→</span></a>
        <a class="wa-opt" href="https://wa.me/{{ $fWhatsapp ?: '8801713009928' }}?text=Hello%20EPEC%2C%20I%20would%20like%20to%20book%20a%20factory%20visit."><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M4 21V5a2 2 0 012-2h8a2 2 0 012 2v16"/><path d="M16 9h3a1 1 0 011 1v11"/><path d="M2 21h20"/><path d="M8 7h2M8 11h2M8 15h2"/></svg>Book a factory visit<span class="arr">→</span></a>
        <a class="wa-opt" href="https://wa.me/{{ $fWhatsapp ?: '8801713009928' }}?text=Hello%20EPEC%2C%20I%20would%20like%20to%20talk%20to%20an%20engineer%20about%20my%20project."><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>Talk to an engineer<span class="arr">→</span></a>
    </div>
    <button type="button" class="wa-menu-btn" id="waMenuBtn" aria-label="Chat on WhatsApp" aria-expanded="false" aria-haspopup="true"><svg viewBox="0 0 24 24" fill="#fff"><path d="M12 2C6.5 2 2 6.1 2 11.1c0 1.8.5 3.5 1.4 5L2 20l4.1-1.3c1.4.8 3 1.2 5.9 1.2 5.5 0 10-4.1 10-9.1S17.5 2 12 2z"/><circle cx="7.5" cy="11" r="1.3" fill="#128C4E"/><circle cx="12" cy="11" r="1.3" fill="#128C4E"/><circle cx="16.5" cy="11" r="1.3" fill="#128C4E"/></svg></button>
</div>

<nav class="mobile-bar" aria-label="Quick actions">
    <a href="tel:{{ preg_replace('/\s+/', '', $fPhone1 ?: '+8801713009928') }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>Call Now</a>
    <a class="mb-wa" href="https://wa.me/{{ $fWhatsapp ?: '8801713009928' }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 12a9 9 0 10-16.6 4.9L3 21l4.2-1.3A9 9 0 0021 12z"/></svg>WhatsApp</a>
    <a class="mb-cta" href="{{ route('quotation.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 3h14v12H9l-5 4V3z"/></svg>Get Quotation</a>
</nav>

