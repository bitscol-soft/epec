@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Message from the MD | EPEC',
        'description' => 'Message from Engr. S. M. Shahjaman Shameem, Managing Director of EPEC — executive involvement and genuine client satisfaction.',
        'url' => route('about.md'),
    ])
@endpush

@section('content')
@php
    $mdName = optional($messageSection)->title ?: 'Engr. S. M. Shahjaman Shameem';
    $mdRole = optional($messageSection)->sub_title ?: 'Managing Director';
    $mdImg = optional($messageSection)->image ?: 'uploads/team/653f3941a59b6.jpg';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>Message from the MD</span></nav>
        <h1>Message from <span class="hl">the MD</span></h1>
        <p>Executive involvement and genuine client satisfaction — a note from our Managing Director.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <div class="md-feature">
                    <img src="{{ asset($mdImg) }}" alt="{{ $mdName }}, {{ $mdRole }}" loading="lazy">
                    <div class="md-feature-info">
                        <span class="md-role">{{ $mdRole }}</span>
                        <h2>{{ $mdName }}</h2>
                        <p>Executive sponsor for every EPEC project — from the first drawing to final handover.</p>
                        <div class="md-chips">
                            <span class="md-chip">Head Office · Uttara, Dhaka</span>
                            <span class="md-chip">Factories · Tangail</span>
                            <span class="md-chip">Est. 2004</span>
                        </div>
                    </div>
                </div>

                @if(optional($messageSection)->description)
                    <div class="md-quote">{!! $messageSection->description !!}</div>
                @else
                    <p class="md-quote"><span class="qm">“</span>Our commitment is executive involvement and genuine client satisfaction. When we promise a date, we build backwards from it — safely, transparently, and without compromise.<span>”</span></p>
                @endif

                <p style="margin-top:26px">Every EPEC project carries executive attention from first drawing to final handover. Our clients return to us — project after project — because we keep our dates, protect their budgets and never hide a problem behind paperwork.</p>
                <p>With two factories in Tangail and an established head office in Uttara, we control quality where it matters most: in design, fabrication and erection. That is how we continue to deliver steel buildings our clients can trust for decades.</p>

                <div class="md-sign">
                    <span class="md-sign-name">{{ $mdName }}</span>
                    <span>{{ $mdRole }}, EPEC</span>
                </div>
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.md'])
                <div class="side-card md-office">
                    <h3>Office of the MD</h3>
                    <p>Questions for leadership, partnership or project matters — reach the MD's office directly.</p>
                    <div class="side-actions">
                        <a class="btn btn-navy" href="{{ route('quotation.index') }}">Get a Quotation</a>
                        <a class="btn btn-outline" href="{{ url('/leadership-team') }}">Meet the Leadership Team</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
