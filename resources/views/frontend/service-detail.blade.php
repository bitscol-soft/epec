@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => $label . ' | EPEC',
        'description' => \Illuminate\Support\Str::limit(strip_tags($lead), 160),
        'url' => route('service.show', $slug),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Services</span><span class="sep">›</span><span>{{ $label }}</span></nav>
        <h1>{!! $h1 !!}</h1>
        <p>{{ $lead }}</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <div class="d-main-img" style="margin-bottom:28px"><img src="{{ str_starts_with($image, 'http') ? $image : asset($image) }}" alt="{{ $alt }}" loading="lazy"></div>
                @if(!empty($introHtml))
                    <p>{!! $introHtml !!}</p>
                @else
                    <p>{{ $intro }}</p>
                @endif

                @if($slug === 'steel-building')
                    @include('frontend.partials.estimator', ['serviceLabel' => $label])
                @endif

                <h2>What's included</h2>
                <ul>
                    @foreach($included as $item)
                        <li>{!! $check !!}<span>{{ $item }}</span></li>
                    @endforeach
                </ul>

                <h2>Our process</h2>
                @foreach($steps as $i => [$title, $desc])
                    <div class="step-row"><span class="n">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><div><h4>{{ $title }}</h4><p>{{ $desc }}</p></div></div>
                @endforeach

                <h2>Recent work</h2>
                <div class="g-grid">
                    @forelse($workProjects as $project)
                        <a class="g-item" href="{{ route('frontend.project.showBySlug', $project) }}">
                            <img src="{{ asset(optional($project->banner)->url ?: 'uploads/slider/slider-2.jpg') }}" alt="{{ $project->title }}" loading="lazy">
                            <span class="g-cap">{{ $project->title }}@if($project->building_size) · {{ $project->building_size }} sqft@endif</span>
                        </a>
                    @empty
                        <p>Recent projects will appear here once published.</p>
                    @endforelse
                </div>
            </div>
            <div>
                <div class="side-card">
                    <h3>Our Services</h3>
                    <div class="side-actions" style="flex-direction:column;align-items:stretch">
                        @foreach($servicesList as $s => $svc)
                            <a class="btn {{ $s === $slug ? 'btn-cta' : 'btn-outline' }} btn-sm" href="{{ route('service.show', $s) }}" style="justify-content:flex-start">{{ $svc['label'] }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
                    <h3 style="color:#fff">Start your project</h3>
                    <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
                    <div class="side-actions">
                        <a class="btn btn-cta" href="{{ route('quotation.index', ['service' => $label]) }}">Get a Quotation →</a>
                        @if($slug === 'trading')
                            <a class="btn btn-outline" href="{{ $storeUrl }}" target="_blank" rel="noopener">Visit Steel Bazar ↗</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
