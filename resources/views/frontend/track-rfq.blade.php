@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Track Your RFQ | EPEC',
        'description' => 'Check the status of your EPEC quotation request by reference number.',
        'url' => route('track.index'),
    ])
    <meta name="robots" content="noindex">
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Track RFQ</span></nav>
        <h1>Track Your <span class="hl">RFQ</span></h1>
        <p>Enter the reference from your confirmation email to see where your quotation request stands.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="form-layout">
            <div class="form-card">
                <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:8px">Request status</h3>
                <form method="GET" action="{{ route('track.index') }}">
                    <div class="field"><label for="trackRef">Quotation reference <span class="req">*</span></label>
                        <input id="trackRef" name="ref" required value="{{ $ref }}" placeholder="EPEC-RFQ-2026-0000" style="text-transform:uppercase">
                    </div>
                    <button class="btn btn-cta" type="submit" style="margin-top:16px;width:100%;justify-content:center">Track Request →</button>
                </form>

                @if($searched && !$quotation)
                    <p class="form-note" style="color:#d33;margin-top:14px">We could not find reference “{{ $ref }}”. Check the number in your confirmation email and try again.</p>
                @endif

                @if($quotation)
                    <div style="margin-top:26px">
                        <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:17px;margin-bottom:6px">Reference <span style="color:var(--cta-dark)">{{ $quotation->reference }}</span></h3>
                        <p class="form-note" style="margin-bottom:16px">
                            Received {{ $quotation->created_at?->format('d M Y') }}
                            @if($quotation->service) · {{ $quotation->service }}@endif
                            @if($quotation->project) · {{ $quotation->project }}@endif
                            @if($quotation->location) · {{ $quotation->location }}@endif
                        </p>
                        <div class="next-steps">
                            <div class="next-step"><span class="n">1</span><div><b>Received</b><p>Your request{{ $quotation->attachment ? ' and attachments' : '' }} reached our engineering team on {{ $quotation->created_at?->format('d M Y') }}.</p></div></div>
                            <div class="next-step"><span class="n" @if(!$quotation->is_read) style="opacity:.45" @endif><span style="position:relative;top:-1px">2</span></span><div><b>{{ $quotation->is_read ? 'Under review' : 'Awaiting review' }}</b><p>{{ $quotation->is_read ? 'Our engineers are studying your drawings and scope for pricing.' : 'Your request is in the queue and will be picked up shortly.' }}</p></div></div>
                            <div class="next-step"><span class="n" style="opacity:.45">3</span><div><b>Quotation sent</b><p>Pricing will be emailed to {{ $quotation->email }} and confirmed by phone or WhatsApp.</p></div></div>
                        </div>
                    </div>
                @endif
            </div>
            <div>
                <div class="side-card">
                    <h3>Need to add details?</h3>
                    <p style="font-size:14.5px">Reply to your confirmation email with your reference number, or call us and quote it.</p>
                    <div class="side-actions"><a class="btn btn-outline" href="tel:+8801713009928">☎ +880 1713-009928</a></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
