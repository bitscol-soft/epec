@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Message from the MD | EPEC',
        'description' => 'Message from Engr. S. M. Shahjaman Shameem, Managing Director of EPEC — executive involvement and genuine client satisfaction.',
        'url' => route('about.md'),
    ])
@endpush

@section('content')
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
                @if(optional($messageSection)->description)
                    <div class="md-quote">{!! $messageSection->description !!}</div>
                @else
                    <p class="md-quote"><span class="qm">“</span>Our commitment is executive involvement and genuine client satisfaction. When we promise a date, we build backwards from it — safely, transparently, and without compromise.<span>”</span></p>
                @endif

                @if(optional($messageSection)->image)
                    <div class="md-person">
                        <img src="{{ asset($messageSection->image) }}" alt="{{ optional($messageSection)->title ?? 'Managing Director' }}" loading="lazy">
                        <div><b>{{ optional($messageSection)->title ?? 'Engr. S. M. Shahjaman Shameem' }}</b><span>{{ optional($messageSection)->sub_title ?? 'Managing Director' }}</span></div>
                    </div>
                @endif

                <p style="margin-top:26px">Every EPEC project carries executive attention from first drawing to final handover. Our clients return to us — project after project — because we keep our dates, protect their budgets and never hide a problem behind paperwork.</p>
                <p>With two factories in Tangail and an established head office in Uttara, we control quality where it matters most: in design, fabrication and erection. That is how we continue to deliver steel buildings our clients can trust for decades.</p>
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.md'])
            </div>
        </div>
    </div>
</section>
@endsection
