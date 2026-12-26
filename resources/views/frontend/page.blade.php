@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => ($page->title ?? 'Page') . ' | EPEC',
        'description' => \Illuminate\Support\Str::limit(strip_tags($page->sub_title ?? $page->description ?? ''), 155),
        'url' => request()->url(),
        'image' => optional(optional($page)->image)->url,
    ])
@endpush

@section('content')
@if($page)
    @php
        $siblings = \App\Models\Page::where('parent', $page->parent)->where('is_active', 1)->orderBy('title')->get();
        $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
    @endphp
    <section class="page-hero">
        <div class="wrap">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span class="sep">›</span>
                <span>{{ ucfirst($page->parent ?: 'Page') }}</span><span class="sep">›</span><span>{{ $page->title }}</span>
            </nav>
            <h1>{{ $page->title }}</h1>
            @if($page->sub_title)<p>{{ $page->sub_title }}</p>@endif
        </div>
    </section>

    <section class="section" style="padding-top:44px">
        <div class="wrap">
            <div class="doc-layout">
                <div class="doc-body">
                    @if(optional($page->image)->url)
                        <div class="d-main-img" style="margin-bottom:28px"><img src="{{ asset($page->image->url) }}" alt="{{ $page->title }}"></div>
                    @endif
                    {!! $page->description !!}
                </div>
                <div>
                    @if(count($siblings) > 1)
                        <div class="side-card">
                            <h3>{{ ucfirst($page->parent ?: 'Pages') }}</h3>
                            @foreach($siblings as $sibling)
                                <a class="doc-side-link {{ $sibling->slug === $page->slug ? 'on' : '' }}" href="{{ route('page.show', $sibling->slug) }}">{{ $sibling->title }} <span>→</span></a>
                            @endforeach
                        </div>
                    @endif
                    <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
                        <h3 style="color:#fff">Discuss your project</h3>
                        <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
                        <div class="side-actions"><a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="section"><div class="wrap">
        <div class="nf-card in">
            <div class="nf-code">404</div>
            <h2 class="title" style="font-size:26px">Page not <span class="hl">found</span></h2>
            <p style="margin:14px auto 24px">This page is not available.</p>
            <a class="btn btn-cta" href="{{ route('home') }}">← Back Home</a>
        </div>
    </div></section>
@endif
@endsection
