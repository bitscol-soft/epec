@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Gallery | EPEC — Steel Building Projects',
        'description' => 'Photographs and videos from EPEC steel building and construction sites across Bangladesh.',
        'url' => route('gallery.index'),
    ])
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Gallery</span></nav>
        <h1>Project <span class="hl">Gallery</span></h1>
        <p>Photographs and videos from EPEC sites across Bangladesh — click any image to view it full-screen.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap" id="galleryWrap">
        <div style="display:flex;justify-content:space-between;gap:18px;flex-wrap:wrap;align-items:center;margin-bottom:22px">
            <div class="g-tabs" role="tablist" aria-label="Gallery type">
                <button class="g-tab" role="tab" aria-selected="true" data-gtab="photos">📷 Photos</button>
                <button class="g-tab" role="tab" aria-selected="false" data-gtab="videos">▶ Videos</button>
            </div>
        </div>

        <div id="gPhotos" class="g-grid">
            @forelse($images ?? [] as $image)
                <button type="button" class="g-item {{ $loop->iteration <= 2 ? 'wide' : '' }}"
                        data-project="{{ optional($image->project)->title }}"
                        data-caption="{{ optional($image->project)->title }}"
                        data-full="{{ asset($image->url) }}">
                    <img src="{{ asset($image->url) }}" alt="{{ optional($image->project)->title }}" loading="lazy">
                    <span class="g-cap">{{ optional($image->project)->title }}</span>
                </button>
            @empty
                @foreach($galleries ?? [] as $gallery)
                    <button type="button" class="g-item {{ $loop->iteration <= 2 ? 'wide' : '' }}"
                            data-project="{{ $gallery->name }}" data-caption="{{ $gallery->name }}"
                            data-full="{{ asset(optional($gallery->image)->url) }}">
                        <img src="{{ asset(optional($gallery->image)->url) }}" alt="{{ $gallery->name }}" loading="lazy">
                        <span class="g-cap">{{ $gallery->name }}</span>
                    </button>
                @endforeach
            @endforelse
        </div>

        <div id="gVideos" class="g-grid" style="display:none">
            <button type="button" class="v-card" data-video="DGSd37-FK5E" data-caption="EPEC Company Video" data-full="{{ asset('uploads/team/team-group.jpg') }}">
                <img src="{{ asset('uploads/team/team-group.jpg') }}" alt="EPEC team — company video" loading="lazy">
                <span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
                <span class="v-meta"><b>EPEC Company Video</b><span>Watch our company film · tap to play</span></span>
            </button>
            @forelse($videos ?? [] as $video)
                @php
                    $vid = null;
                    if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', (string) $video->url, $m)) { $vid = $m[1]; }
                    elseif (preg_match('~^[A-Za-z0-9_-]{11}$~', trim((string) $video->url))) { $vid = trim((string) $video->url); }
                @endphp
                @if($vid)
                    <button type="button" class="v-card" data-video="{{ $vid }}" data-caption="{{ optional($video->project)->title ?? 'Project Video' }} — project video" data-full="{{ asset(optional($video->project)->banner) }}">
                        <img src="{{ asset(optional($video->project)->banner) }}" alt="{{ optional($video->project)->title }} video" loading="lazy">
                        <span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
                        <span class="v-meta"><b>{{ optional($video->project)->title ?? 'Project Video' }}</b><span>Project video · tap to play</span></span>
                    </button>
                @else
                    <a class="v-card" href="{{ str_starts_with($video->url, 'http') ? $video->url : asset($video->url) }}" target="_blank" rel="noopener">
                        <img src="{{ asset(optional($video->project)->banner) }}" alt="{{ optional($video->project)->title }} video" loading="lazy">
                        <span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
                        <span class="v-meta"><b>{{ optional($video->project)->title ?? 'Project Video' }}</b><span>Watch video</span></span>
                    </a>
                @endif
            @empty
                {{-- Project videos added in admin appear below the company video. --}}
            @endforelse
        </div>

        @if(($images ?? null) && method_exists($images, 'links'))
            <div class="pagination" style="border:0;background:none">{{ $images->links() }}</div>
        @endif
    </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-label="Image viewer">
    <button class="lb-btn" id="lbClose" aria-label="Close viewer"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <button class="lb-btn" id="lbPrev" aria-label="Previous image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M15 5l-7 7 7 7"/></svg></button>
    <div class="lb-box">
        <img id="lbImg" src="" alt="Gallery image">
        <p class="lb-cap" id="lbCaption"></p>
        <p class="lb-count" id="lbCount"></p>
    </div>
    <button class="lb-btn" id="lbNext" aria-label="Next image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M9 5l7 7-7 7"/></svg></button>
</div>
@endsection
