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

        <div class="form-layout">
            @if(optional($locationMap)->value)
                <div class="map-frame"><iframe title="EPEC head office map" loading="lazy" src="{{ $locationMap->value }}"></iframe></div>
            @else
                <div class="map-frame"><iframe title="EPEC head office map — Uttara, Dhaka" loading="lazy" src="https://www.google.com/maps?q=Uttara%20Sector%204%2C%20Dhaka%2C%20Bangladesh&output=embed"></iframe></div>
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
    </div>
</section>
@endsection
