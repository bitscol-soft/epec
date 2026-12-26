@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Awards & Certifications | EPEC',
        'description' => 'EPEC awards and certifications recognising quality, safety and disciplined steel building delivery.',
        'url' => route('about.awards'),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>Awards &amp; Certifications</span></nav>
        <h1>Awards &amp; <span class="hl">Certifications</span></h1>
        <p>Recognition of the quality and discipline behind every EPEC steel building.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <div class="award-logos" style="margin:0 0 30px">
                    @forelse($awards ?? [] as $award)
                        @if($award->image)
                            <figure><img src="{{ asset($award->image) }}" alt="{{ $award->title }}" loading="lazy"></figure>
                        @endif
                    @empty
                        <p>Awards coming soon.</p>
                    @endforelse
                </div>
                <p>EPEC's certifications and awards reflect a simple operating discipline: documented quality with health, safety and environment at every stage — from raw material selection and fabrication in Tangail to erection and handover on site.</p>
                <h2>What this means for clients</h2>
                <ul>
                    <li>{!! $check !!}<span>Certified materials and fabrication processes, inspected before dispatch</span></li>
                    <li>{!! $check !!}<span>QHSE commitment on every site — quality, health, safety and environment</span></li>
                    <li>{!! $check !!}<span>Documented handover with maintenance support after completion</span></li>
                </ul>
                @if(count($awards ?? []) > 0)
                    <h2>Award titles</h2>
                    <ul>
                        @foreach($awards as $award)
                            <li>{!! $check !!}<span>{{ $award->title }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.awards'])
            </div>
        </div>
    </div>
</section>
@endsection
