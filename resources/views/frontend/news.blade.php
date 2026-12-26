@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'News & Updates | EPEC',
        'description' => 'EPEC news — project milestones and company updates.',
        'url' => route('news.index'),
    ])
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>News</span></nav>
        <h1>News &amp; <span class="hl">Updates</span></h1>
        <p>Project milestones, company news and steel-building insights from EPEC.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <form method="GET" action="{{ route('news.index') }}" style="display:flex;gap:10px;max-width:520px;margin-bottom:26px" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search headlines…" aria-label="Search news" style="flex:1">
            <button class="btn btn-navy" type="submit">Search</button>
        </form>
        <div class="proj-grid">
            @forelse($articles as $article)
                <article class="proj-card">
                    <div class="proj-media">
                        <span class="badge b-ongoing">{{ $article->created_at?->format('d M Y') }}</span>
                        <img src="{{ asset(optional($article->image)->url ?: 'uploads/slider/slider-3.jpg') }}" alt="{{ $article->title }}" loading="lazy">
                    </div>
                    <div class="proj-body">
                        <h3><a href="{{ route('page.show', $article->slug) }}">{{ $article->title }}</a></h3>
                        <p style="font-size:14.5px">{{ \Illuminate\Support\Str::limit(strip_tags($article->sub_title ?: $article->description ?: ''), 150) }}</p>
                        <div class="proj-foot"><a class="proj-quote" href="{{ route('page.show', $article->slug) }}">Read Article</a></div>
                    </div>
                </article>
            @empty
                <p>No news articles published yet — check back soon.</p>
            @endforelse
        </div>
        <div class="pagination" style="border:0;background:none">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
