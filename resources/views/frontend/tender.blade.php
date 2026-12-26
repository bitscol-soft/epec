@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Tender & BOQ Submissions | EPEC',
        'description' => 'Submit tender and BOQ enquiries for itemised steel-building pricing within 1 working day.',
        'url' => route('tender.index'),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Tender &amp; BOQ</span></nav>
        <h1>Tender &amp; <span class="hl">BOQ</span> Submissions</h1>
        <p>Contractors and consultants: submit your BOQ enquiry through our guided form — itemised pricing from our engineers within 1 working day.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <h2 style="margin-top:0">How tender pricing works</h2>
                <div class="next-steps">
                    <div class="next-step"><span class="n">1</span><div><b>Submit your BOQ &amp; drawings</b><p>Use the guided quotation form — structure, quantities and specifications in one place.</p></div></div>
                    <div class="next-step"><span class="n">2</span><div><b>Itemised pricing</b><p>Our engineers study your documents and respond with itemised rates, usually within 1 working day.</p></div></div>
                    <div class="next-step"><span class="n">3</span><div><b>Clarification &amp; award</b><p>We clarify scope, attend pre-bid meetings where required, and support award through handover.</p></div></div>
                </div>
                <h2>Documents to include</h2>
                <ul>
                    <li>{!! $check !!}<span>BOQ / bill of quantities with item descriptions and units</span></li>
                    <li>{!! $check !!}<span>Structural drawings (GA, sections) or concept sketch with dimensions</span></li>
                    <li>{!! $check !!}<span>Project location, site conditions and access constraints</span></li>
                    <li>{!! $check !!}<span>Required programme — tender deadline and construction start</span></li>
                    <li>{!! $check !!}<span>Any standards or specifications the pricing must follow (BNBC, ASTM, etc.)</span></li>
                </ul>
                <p>Files are kept confidential and used only to prepare your quotation. NDAs are available for competitive tenders — mention it in your submission.</p>
            </div>
            <div>
                <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
                    <h3 style="color:#fff">Submit a tender enquiry</h3>
                    <p style="font-size:14.5px;color:#B9CCE2">The guided form collects everything our engineers need — building type, dimensions, cladding, crane loads and timeline — and compiles your brief automatically.</p>
                    <div class="side-actions"><a class="btn btn-cta" href="{{ route('quotation.index', ['mode' => 'adv']) }}">Open Guided Form →</a></div>
                </div>
                <div class="side-card">
                    <h3>Talk to tenders desk</h3>
                    <div class="side-actions">
                        <a class="btn btn-outline" href="tel:+8801713009928">☎ +880 1713-009928</a>
                        <a class="btn btn-outline" href="mailto:info@epec.com.bd">✉ info@epec.com.bd</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
