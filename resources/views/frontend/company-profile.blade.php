@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Company Profile | EPEC — Steel Building & Construction',
        'description' => 'About EPEC — Environmental Protection Engineering & Consultants Ltd, steel building and construction management since 2004, Uttara Dhaka.',
        'url' => route('about.profile'),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>Company Profile</span></nav>
        <h1>Company <span class="hl">Profile</span></h1>
        <p>Environmental Protection Engineering &amp; Consultants Ltd — contracting and construction management since 2004, headquartered in Uttara, Dhaka.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <div class="d-main-img" style="margin-bottom:28px"><img src="{{ asset(optional($aboutSection)->image ?: 'uploads/section/about-epec.jpg') }}" alt="EPEC engineers reviewing fabrication drawings at a steel building erection site" loading="lazy"></div>
                @if(optional($aboutSection)->about)
                    {!! $aboutSection->about !!}
                @else
                    <p>Environmental Protection Engineering &amp; Consultants Ltd (EPEC) is a contracting and construction management firm, founded in 2004 and located at Uttara, Dhaka. We offer personalised, professional service in a cost-effective and timely approach — without sacrificing quality. In today's competitive market, repeat customers make up 90% of our clientele, returning to us for everything from renovations to full buildings.</p>
                @endif
                <h2>What we do</h2>
                <ul>
                    <li>{!! $check !!}<span><b>EPEC Steel Building</b> — planning &amp; design, fabrication, transportation &amp; erection, delivery &amp; maintenance</span></li>
                    <li>{!! $check !!}<span><b>Construction Management</b> — planning, drawings &amp; documentation, implementation, handover &amp; maintenance</span></li>
                    <li>{!! $check !!}<span><b>EPEC Real Estate Ltd</b> — acquisition, planning &amp; design, construction and handover</span></li>
                    <li>{!! $check !!}<span><b>EPEC Design Studio</b> — interior design, wooden &amp; MS furniture, stairs, railings, grills and main gates</span></li>
                    <li>{!! $check !!}<span><b>Trading &amp; E-Commerce</b> — durable, standard-quality products with safe delivery via Steel Bazar</span></li>
                </ul>
                <h2>How we deliver</h2>
                <p>Our engineers plan every stage before steel is cut: drawings and documentation first, fabrication at our Tangail factories under QA inspection, then transportation and on-site erection by EPEC crews — closing with documented handover and maintenance support.</p>
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.profile'])
                                <div class="side-card">
                    <h3>Downloads</h3>
                    <p style="font-size:14px">Company documents for consultants, contractors and clients.</p>
                    <div class="side-actions" style="flex-direction:column;align-items:stretch">
                        <a class="btn btn-outline btn-sm" href="{{ asset('downloads/epec-company-profile.pdf') }}" download>⬇ Company Profile (PDF)</a>
                        <a class="btn btn-outline btn-sm" href="{{ asset('downloads/peb-specifications.pdf') }}" download>⬇ PEB Specifications</a>
                        <a class="btn btn-outline btn-sm" href="{{ asset('downloads/qc-hse-statement.pdf') }}" download>⬇ QC &amp; HSE Statement</a>
                    </div>
                </div>
<div class="side-card">
                    <h3>EPEC at a glance</h3>
                    <table class="spec-table" style="border:0;box-shadow:none;background:none">
                        <tr><th>Founded</th><td>2004</td></tr>
                        <tr><th>Head office</th><td>Uttara, Dhaka</td></tr>
                        <tr><th>Factories</th><td>Tangail (2)</td></tr>
                        <tr><th>Motto</th><td>“We Deliver”</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
