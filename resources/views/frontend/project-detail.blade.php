@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => $project->title . ' | EPEC Projects',
        'description' => \Illuminate\Support\Str::limit(strip_tags($project->details ?: $project->address), 155),
        'url' => route('frontend.project.showBySlug', $project),
        'image' => optional($project->banner)->url ?: 'uploads/slider/slider-1.jpg',
    ])
@endpush

@section('content')
@php
    $pin = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>';
    $phaseName = optional($project->phase)->name ?? '';
    $badgeClass = str_contains(strtolower($phaseName), 'complete') ? 'b-completed' : (str_contains(strtolower($phaseName), 'upcoming') ? 'b-upcoming' : 'b-ongoing');
    $specs = [
        'Project Location' => $project->address ?: '—',
        'Project Type' => optional($project->type)->name ?? '—',
        'Category' => optional($project->category)->name ?? '—',
        'Phase / Status' => $phaseName ?: '—',
        'Duration' => $project->duration ?: '—',
        'Start Date' => $project->start_time ?: '—',
        'Completion Date' => $project->complete_time ?: '—',
        'Area / Size' => $project->building_size ? $project->building_size . ' Square Ft' : '—',
        'Construction Status' => $project->construction_status ?: $phaseName ?: '—',
    ];
@endphp

<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span class="sep">›</span>
            <a href="{{ route('frontend.projects') }}">Projects</a><span class="sep">›</span>
            <span>{{ $project->title }}</span>
        </nav>
        <h1>{{ $project->title }}</h1>
        <p>{!! $pin !!} {{ $project->address }}</p>
        <div class="badges">
            @if($phaseName)<span class="badge {{ $badgeClass }}" style="position:static">{{ $phaseName }}</span>@endif
            @if(optional($project->type)->name)<span class="chip">{{ $project->type->name }}</span>@endif
            @if($project->building_size)<span class="chip">{{ $project->building_size }} sqft</span>@endif
        </div>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="detail-layout">
            <div>
                <div class="d-main-img">
                    <img id="detailMainImg" src="{{ asset(optional($sliders->first())->url ?? $project->banner) }}" alt="{{ $project->title }}">
                </div>
                @if(count($sliders) > 1)
                    <div class="d-thumbs">
                        @foreach($sliders as $slider)
                            <button type="button" class="d-thumb {{ $loop->first ? 'on' : '' }}" data-full="{{ asset($slider->url) }}"><img src="{{ asset($slider->url) }}" alt="{{ $project->title }} photo {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="d-tabs" role="tablist" aria-label="Project details">
                    <button class="d-tab" role="tab" aria-selected="true" data-tab="overview">Overview</button>
                    <button class="d-tab" role="tab" aria-selected="false" data-tab="details">Project Details</button>
                    <button class="d-tab" role="tab" aria-selected="false" data-tab="gallery">Gallery &amp; Video</button>
                </div>

                <div class="d-pane active" data-pane="overview">
                    <h2 class="title" style="font-size:28px;margin-bottom:18px">Project <span class="hl">Overview</span></h2>
                    <table class="spec-table">
                        @foreach($specs as $label => $value)
                            <tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>
                        @endforeach
                    </table>
                </div>

                <div class="d-pane" data-pane="details">
                    <h2 class="title" style="font-size:28px;margin-bottom:16px">Project <span class="hl">Details</span></h2>
                    {!! $project->details ?: '<p>Project details will be published from the CMS.</p>' !!}
                </div>

                <div class="d-pane" data-pane="gallery">
                    <h2 class="title" style="font-size:28px;margin-bottom:18px">Photo <span class="hl">Gallery</span></h2>
                    @if(count($galleries))
                        <div class="g-grid">
                            @foreach($galleries as $gallery)
                                <a class="g-item" href="{{ asset($gallery->url) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset($gallery->url) }}" alt="{{ $project->title }} gallery photo" loading="lazy">
                                    <span class="g-cap">{{ $project->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p>No gallery photos yet for this project.</p>
                    @endif

                    @if(count($videos))
                        <h2 class="title" style="font-size:28px;margin:30px 0 16px">Project <span class="hl">Video</span></h2>
                        <div class="g-grid">
                            @foreach($videos as $video)
                                @php
                                    $vid = null;
                                    if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', (string) $video->url, $m)) { $vid = $m[1]; }
                                    elseif (preg_match('~^[A-Za-z0-9_-]{11}$~', trim((string) $video->url))) { $vid = trim((string) $video->url); }
                                @endphp
                                @if($vid)
                                    <button type="button" class="v-card" data-video="{{ $vid }}" data-caption="{{ $project->title }} — project video" data-full="{{ asset($project->banner) }}">
                                        <img src="{{ asset($project->banner) }}" alt="{{ $project->title }} video" loading="lazy">
                                        <span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
                                        <span class="v-meta"><b>{{ $project->title }} — Video</b><span>Project video · tap to play</span></span>
                                    </button>
                                @else
                                    <a class="v-card" href="{{ str_starts_with($video->url, 'http') ? $video->url : asset($video->url) }}" target="_blank" rel="noopener">
                                        <img src="{{ asset($project->banner) }}" alt="{{ $project->title }} video" loading="lazy">
                                        <span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
                                        <span class="v-meta"><b>{{ $project->title }} — Video</b><span>Watch project video</span></span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(($sliders ?? collect())->count())
                    <h2 style="margin-top:36px">Construction Progress</h2>
                    @foreach($sliders->take(4) as $i => $slider)
                        <div class="prog-item">
                            <img src="{{ asset($slider->url) }}" alt="{{ $project->title }} progress {{ $i + 1 }}" loading="lazy">
                            <div><span class="prog-when">Stage {{ $i + 1 }}</span><br><b>Site progress {{ $i + 1 }}</b><p style="font-size:14.5px">Photograph from the EPEC project gallery for {{ $project->title }}.</p><div class="prog-bar"><span style="width: {{ [100, 85, 60, 30][$i] ?? 30 }}%"></span></div></div>
                        </div>
                    @endforeach
                @endif

                @if($project->location_map)
                    <div class="map-frame" style="margin-top:34px"><div class="map-facade" data-map-src="{{ $project->location_map }}"><div><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><p><b>Project location</b></p><p class="form-note" style="margin:6px 0 14px">The map loads on demand to keep this page fast.</p><button type="button" class="btn btn-navy btn-sm">Load Map</button></div></div></div>
                @endif

                <div class="prevnext">
                    <a class="btn btn-outline btn-sm" href="{{ route('frontend.projects') }}">← All Projects</a>
                    <a class="btn btn-outline btn-sm" href="{{ route('quotation.index', ['project' => $project->title]) }}">Quote a Similar Project →</a>
                </div>
            </div>

            <div>
                <div class="side-card">
                    <h3>Start a Similar Project</h3>
                    <p style="font-size:14.5px">Get a quotation for a building like this one — tell us your size and location.</p>
                    <div class="side-actions">
                        <a class="btn btn-cta" href="{{ route('quotation.index', ['project' => $project->title]) }}">Get a Quotation →</a>
                        <a class="btn btn-outline" href="{{ route('contact.index') }}">Book a Factory Visit</a>
                    </div>
                    <div class="share-row">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('frontend.project.showBySlug', $project)) }}" target="_blank" rel="noopener">Facebook</a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('frontend.project.showBySlug', $project)) }}" target="_blank" rel="noopener">LinkedIn</a>
                        <a href="https://wa.me/?text={{ urlencode($project->title . ' — EPEC project') }}">WhatsApp</a>
                    </div>
                </div>
                @if(file_exists(public_path('uploads/brochures/' . $project->slug . '.pdf')))
                    <div class="side-card">
                        <h3>Project Brochure</h3>
                        <p style="font-size:14.5px">Download the one-page project summary (PDF) — specs, scope and key facts.</p>
                        <div class="side-actions"><a class="btn btn-outline" href="{{ asset('uploads/brochures/' . $project->slug . '.pdf') }}" download>⬇ Download Brochure (PDF)</a></div>
                    </div>
                @endif
                <div class="side-card">
                    <h3>Register Your Interest</h3>
                    <p style="font-size:14.5px">Planning something similar? Register to receive project updates and launch information.</p>
                    @if(session('success'))<p style="font-weight:700;color:var(--good);margin-bottom:12px">✓ {{ session('success') }}</p>@endif
                    <form class="mini-form" method="POST" action="{{ route('project.register-interest') }}">
                        @csrf
                        <div class="field"><label>Your name <span class="req">*</span></label><input name="name" required minlength="2" value="{{ old('name') }}" placeholder="Full name"></div>
                        <div class="field"><label>Email <span class="req">*</span></label><input type="email" name="email" required value="{{ old('email') }}" placeholder="you@company.com"></div>
                        <div class="field"><label>Phone / WhatsApp</label><input name="phone" value="{{ old('phone') }}" placeholder="+880 …"></div>
                        <input type="hidden" name="project" value="{{ $project->title }}">
                        <button class="btn btn-cta btn-sm" type="submit">Register Interest →</button>
                    </form>
                </div>
                <div class="side-card">
                    <h3>Key Facts</h3>
                    <table class="spec-table" style="border:0;box-shadow:none;background:none">
                        <tr><th>Status</th><td>{{ $phaseName ?: '—' }}</td></tr>
                        <tr><th>Size</th><td>{{ $project->building_size ? $project->building_size . ' sqft' : '—' }}</td></tr>
                        <tr><th>Category</th><td>{{ optional($project->category)->name ?? '—' }}</td></tr>
                        <tr><th>Location</th><td>{{ optional($project->location)->name ?? $project->address }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        @if(count($similarProjects))
            <h2 class="title" style="margin-top:56px">Similar <span class="hl">Projects</span></h2>
            <div class="proj-grid" style="margin-top:28px">
                @foreach($similarProjects as $similar)
                    <article class="proj-card">
                        <div class="proj-media">
                            <span class="badge {{ str_contains(strtolower(optional($similar->phase)->name ?? ''), 'complete') ? 'b-completed' : (str_contains(strtolower(optional($similar->phase)->name ?? ''), 'upcoming') ? 'b-upcoming' : 'b-ongoing') }}">{{ optional($similar->phase)->name }}</span>
                            <img src="{{ asset($similar->banner) }}" alt="{{ $similar->title }}" loading="lazy">
                        </div>
                        <div class="proj-body">
                            <h3><a href="{{ route('frontend.project.showBySlug', $similar) }}">{{ $similar->title }}</a></h3>
                            <p class="proj-loc">{!! $pin !!}{{ $similar->address }}</p>
                            <div class="proj-meta">
                                @if(optional($similar->type)->name)<span class="pchip">{{ $similar->type->name }}</span>@endif
                                @if($similar->building_size)<span class="pchip"><b>{{ $similar->building_size }}</b> sqft</span>@endif
                            </div>
                            <div class="proj-foot">
                                <a class="proj-quote" href="{{ route('quotation.index', ['project' => $similar->title]) }}">Get Quote for Similar Work</a>
                                <span class="proj-arrow"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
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
    <button class="lb-btn" id="lbNext" aria-label="Next image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M9 5l7 7 7 7"/></svg></button>
</div>
@endsection
