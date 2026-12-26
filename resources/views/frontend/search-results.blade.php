@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Search | EPEC',
        'description' => 'Search EPEC projects, services and pages.',
        'url' => route('search'),
    ])
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Search</span></nav>
        <h1>Search <span class="hl">EPEC</span></h1>
        <p>Search projects, services and pages across the site.</p>
        <form method="GET" action="{{ route('search') }}" role="search" style="max-width:620px;margin-top:22px;display:flex;gap:10px">
            <input type="search" name="q" value="{{ $q }}" placeholder="e.g. Mirsharai, steel building, quotation…" aria-label="Search query" style="flex:1">
            <button class="btn btn-cta" type="submit">Search</button>
        </form>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        @if($q === '')
            <p>Try “Mirsharai”, “steel building” or “quotation”.</p>
        @else
            <p style="margin-bottom:24px">{{ ($projects->count() + $pages->count()) }} result(s) for <b>“{{ $q }}”</b></p>

            @if($projects->count())
                <h2 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:20px;margin-bottom:16px">Projects</h2>
                <div class="map-list" style="margin-bottom:36px">
                    @foreach($projects as $project)
                        <a class="map-item" href="{{ route('frontend.project.showBySlug', $project) }}">
                            <span class="map-dot" style="background:#F15A25"></span>
                            <span><b>{{ $project->title }}</b><span>{{ optional($project->location)->name }}@if(optional($project->phase)->name) · {{ $project->phase->name }}@endif@if($project->building_size) · {{ $project->building_size }} sqft@endif</span></span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if($pages->count())
                <h2 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:20px;margin-bottom:16px">Pages</h2>
                <div class="map-list">
                    @foreach($pages as $page)
                        <a class="map-item" href="{{ route('page.show', $page->slug) }}">
                            <span class="map-dot" style="background:#1966B2"></span>
                            <span><b>{{ $page->title }}</b><span>{{ \Illuminate\Support\Str::limit(strip_tags($page->sub_title ?: $page->description ?: ''), 120) }}</span></span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if(!$projects->count() && !$pages->count())
                <p>No matches found. Try a project name, location or service.</p>
            @endif
        @endif
    </div>
</section>
@endsection
