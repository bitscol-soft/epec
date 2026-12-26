@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Leadership & Team | EPEC',
        'description' => 'EPEC leadership and engineering team — chairman, managing director, directors and resident engineers.',
        'url' => route('about.leadership'),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>Leadership &amp; Team</span></nav>
        <h1>Leadership <span class="hl">&amp; Team</span></h1>
        <p>The people behind EPEC's delivery — executive leadership, directors and resident engineers on site.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="team-grid wide">
            @forelse($teams ?? [] as $member)
                <article class="person {{ str_contains($member->designation ?? '', 'Managing Director') ? 'featured' : '' }}">
                    @if(optional($member->image)->url)
                        <img src="{{ asset($member->image->url) }}" alt="{{ $member->name }}" loading="lazy">
                    @endif
                    <div class="person-body"><b>{{ $member->name }}</b><span>{{ $member->designation }}</span>@if(str_contains($member->designation ?? '', 'Managing Director'))<p>Executive sponsor for every project — read his message to clients and partners.</p><a class="md-link" href="{{ route('about.md') }}">Message from the MD →</a>@endif</div>
                </article>
            @empty
                <p>Leadership profiles coming soon.</p>
            @endforelse
        </div>

        <div class="doc-layout" style="margin-top:44px">
            <div class="doc-body">
                <h2 style="margin-top:0">Our wider engineering team</h2>
                <p>Behind our leadership, EPEC's engineers and site teams deliver projects across Bangladesh:</p>
                <ul>
                    <li>{!! $check !!}<span><b>Engr. Rakibul Islam</b> — Deputy Chief Engineer</span></li>
                    <li>{!! $check !!}<span><b>Engr. Atiqur Rahman</b> — Resident Engineer</span></li>
                    <li>{!! $check !!}<span><b>Engr. Md. Atiqur Rahman Parvez</b> — Resident Engineer</span></li>
                </ul>
                <p>Team profiles, photographs and designations are managed in the CMS (Team module).</p>
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.leadership'])
            </div>
        </div>
    </div>
</section>
@endsection
