@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Contact Us | EPEC — Uttara Dhaka & Tangail Factories',
        'description' => 'EPEC head office in Uttara, Dhaka and factories in Tangail. Phones, emails, map and contact form.',
        'url' => route('contact.index'),
    ])
@endpush

@section('content')
@php
    $icoH = '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-5h6v5"/></svg>';
    $icoF = '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 21h18M5 21V10l5 3V10l5 3V6h4v15M8 17h.01M12 17h.01M16 17h.01"/></svg>';
@endphp

<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Contact</span></nav>
        <h1>Get in <span class="hl">Touch</span></h1>
        <p>Visit our head office in Uttara or either Tangail factory — or send a message and we will reply within one working day.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="service-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:36px">
            @forelse($contacts ?? [] as $contact)
                <article class="office-card">
                    <span class="svc-icon">{!! $loop->first ? $icoH : $icoF !!}</span>
                    <h3>{{ $contact->contact_of }}</h3>
                    <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>{{ $contact->address }}</span></p>
                    @if($contact->email)<p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>@endif
                    @if($contact->phone_number)<p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg><a href="tel:{{ preg_replace('/\s+/', '', $contact->phone_number) }}">{{ $contact->phone_number }}</a></p>@endif
                    @if($contact->qr_code)<img src="{{ asset($contact->qr_code) }}" alt="QR code for {{ $contact->contact_of }}" style="width:92px;height:92px;object-fit:contain;margin-top:10px;border-radius:8px" loading="lazy">@endif
                </article>
            @empty
                <p>No office contacts published yet.</p>
            @endforelse
        </div>

        <h2 style="margin:0 0 16px">Global Offices</h2>
        <div class="service-grid" style="grid-template-columns:repeat(2,1fr);margin-bottom:36px">
            <article class="office-card">
                <span class="svc-icon">{!! $icoH !!}</span>
                <h3>EPEC Inc — New York, USA</h3>
                <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>225 West 34th Street, Floor 9, Office 1023, New York, NY 10122, USA</span></p>
                <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:info@epecinc.com">info@epecinc.com</a></p>
                <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg><a href="tel:+12125186455">+1 (212) 518-6455</a></p>
            </article>
            <article class="office-card">
                <span class="svc-icon">{!! $icoH !!}</span>
                <h3>Malaysia Office — Kuala Lumpur</h3>
                <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>A 15-02, Wangsa 9 Residency, Jalan Wangsa Perdana 1, Wangsa Maju, 53300 Kuala Lumpur, Malaysia</span></p>
                <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:info.epecbd@gmail.com">info.epecbd@gmail.com</a></p>
                <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg><a href="tel:+601136154758">+60 11-3615 4758</a></p>
            </article>
        </div>

        <div class="form-layout">
            @if(optional($locationMap)->value)
                <div class="map-frame"><div class="map-facade" data-map-src="{{ $locationMap->value }}"><div><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><p><b>Head Office</b></p><p class="form-note" style="margin:6px 0 14px">The map loads on demand to keep this page fast.</p><button type="button" class="btn btn-navy btn-sm">Load Map</button></div></div></div>
            @else
                <div class="map-frame"><div class="map-facade" data-map-src="https://www.google.com/maps?q=Uttara%20Sector%204%2C%20Dhaka%2C%20Bangladesh&output=embed"><div><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><p><b>Head Office — Uttara, Dhaka</b></p><p class="form-note" style="margin:6px 0 14px">The map loads on demand to keep this page fast.</p><button type="button" class="btn btn-navy btn-sm">Load Map</button></div></div></div>
            @endif

            <div class="form-card">
                <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:6px">Send us a message</h3>
                <p style="font-size:14px;margin-bottom:20px">We reply within 1 working day.</p>

                @if(session('success'))
                    <div class="success-panel" style="display:block;text-align:left;padding:0 0 14px">
                        <p style="font-weight:700;color:var(--good)">✓ {{ session('success') }}</p>
                    </div>
                @endif

                <form id="contactForm" method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field"><label for="cName">Your name <span class="req">*</span></label>
                            <input id="cName" name="name" required minlength="2" value="{{ old('name') }}" placeholder="Full name">
                            @error('name')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field"><label for="cPhone">Phone <span class="req">*</span></label>
                            <input id="cPhone" name="phone" required value="{{ old('phone') }}" placeholder="+880 …">
                            @error('phone')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field full"><label for="cEmail">Email <span class="req">*</span></label>
                            <input id="cEmail" name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com">
                            @error('email')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field full"><label for="cMsg">Message <span class="req">*</span></label>
                            <textarea id="cMsg" name="message" rows="4" required placeholder="How can we help?">{{ old('message') }}</textarea>
                            @error('message')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                    </div>
                    <button class="btn btn-cta" type="submit" style="width:100%;justify-content:center;margin-top:20px">Send Message →</button>
                    <p class="form-note">Prefer a quotation with drawings? Use <a href="{{ route('quotation.index') }}" style="color:var(--steel);font-weight:700">Get a Quotation</a>.</p>
                </form>
            </div>
        </div>
        <div class="dual-forms">
            <div class="form-card">
                <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:6px">Book a Factory Visit</h3>
                <p style="font-size:14px;margin-bottom:18px">See fabrication in Tangail or meet us in Uttara — pick a date and we will confirm.</p>
                <form method="POST" action="{{ route('contact.visit') }}">@csrf
                    <div class="form-grid">
                        <div class="field"><label>Your name <span class="req">*</span></label><input name="name" required minlength="2" value="{{ old('name') }}" placeholder="Full name"></div>
                        <div class="field"><label>Phone <span class="req">*</span></label><input name="phone" required value="{{ old('phone') }}" placeholder="+880 …"></div>
                        <div class="field"><label>Email <span class="req">*</span></label><input name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com"></div>
                        <div class="field"><label>Preferred date <span class="req">*</span></label><input name="date" type="date" required value="{{ old('date') }}"></div>
                        <div class="field full"><label>Visit location</label><select name="factory"><option>Factory 1 — Karatia, Tangail</option><option>Factory 2 — Rabna Bypass, Tangail</option><option>Head Office — Uttara, Dhaka</option></select></div>
                        <div class="field full"><label>What would you like to see?</label><textarea name="message" rows="3" placeholder="e.g. PEB fabrication line…">{{ old('message') }}</textarea></div>
                    </div>
                    <button class="btn btn-navy" type="submit" style="width:100%;justify-content:center;margin-top:18px">Request Visit →</button>
                </form>
            </div>
            <div class="form-card">
                <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:6px">Request a Callback</h3>
                <p style="font-size:14px;margin-bottom:18px">Prefer we call you? Leave a number and a good time.</p>
                <form method="POST" action="{{ route('contact.callback') }}">@csrf
                    <div class="form-grid">
                        <div class="field"><label>Your name <span class="req">*</span></label><input name="name" required minlength="2" value="{{ old('name') }}" placeholder="Full name"></div>
                        <div class="field"><label>Phone <span class="req">*</span></label><input name="phone" required value="{{ old('phone') }}" placeholder="+880 …"></div>
                        <div class="field"><label>Email <span class="req">*</span></label><input name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com"></div>
                        <div class="field"><label>Best time</label><select name="time"><option>Morning (9am–12pm)</option><option>Afternoon (12–4pm)</option><option>Evening (4–7pm)</option></select></div>
                        <div class="field full"><label>Topic <span style="text-transform:none;letter-spacing:0">(optional)</span></label><input name="topic" value="{{ old('topic') }}" placeholder="e.g. Steel building for a garment factory"></div>
                    </div>
                    <button class="btn btn-navy" type="submit" style="width:100%;justify-content:center;margin-top:18px">Request Callback →</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
