@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Mission, Vision & Values | EPEC',
        'description' => 'EPEC mission, vision and company values — quality, health, safety, environment, transparency and integrity.',
        'url' => route('about.mission'),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>Mission, Vision &amp; Values</span></nav>
        <h1>Mission, Vision <span class="hl">&amp; Values</span></h1>
        <p>The principles behind every EPEC steel building — safely delivered, on time, without compromise.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <h2 style="margin-top:0">Our Mission</h2>
                @if(optional($aboutSection)->mission)
                    {!! $aboutSection->mission !!}
                @else
                    <p>To safely deliver any project, any time, in any environment for our customers, shareholders, employees, and the communities we serve. Our mission defines what we set out to do each day.</p>
                @endif

                <h2>Our Vision</h2>
                @if(optional($aboutSection)->vission)
                    {!! $aboutSection->vission !!}
                @else
                    <p>To be the country's Contractor and Employer of Choice by safely and consistently delivering successful and innovative projects and services anywhere in the country. To that end, EPEC Ltd's motto is simply: <b>“We Deliver.”</b></p>
                @endif

                <h2>Our Values</h2>
                @if(optional($aboutSection)->value)
                    {!! $aboutSection->value !!}
                @else
                    <ul class="values-list">
                        <li>{!! $check !!}<span><b>Quality, Safety &amp; Environment</b> — the highest standards in every project, with safety, sustainability and environmental responsibility first.</span></li>
                        <li>{!! $check !!}<span><b>People &amp; Relationships</b> — an open, collaborative workplace built on mutual trust, respect and shared success.</span></li>
                        <li>{!! $check !!}<span><b>Transparency &amp; Accountability</b> — honesty, discipline and clear communication in all our business.</span></li>
                        <li>{!! $check !!}<span><b>Risk Awareness</b> — proactive, best-in-class risk management for project reliability and safety.</span></li>
                        <li>{!! $check !!}<span><b>Integrity</b> — strong ethical values, doing the right thing in every situation.</span></li>
                        <li>{!! $check !!}<span><b>Financial Responsibility</b> — managing resources efficiently for sustainable stakeholder value.</span></li>
                    </ul>
                @endif
                <p>These values are operational, not decorative: they shape how we plan, fabricate, erect and hand over every building — and they are why most of our work comes from returning clients.</p>
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.mission'])
            </div>
        </div>
    </div>
</section>
@endsection
