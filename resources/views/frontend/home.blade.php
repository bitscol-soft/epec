@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'EPEC | Leading Steel Building and Construction Company in Dhaka, Bangladesh',
        'description' => 'Environmental Protection Engineering & Consultants Ltd (EPEC) — planning, fabrication and erection of pre-engineered steel buildings in Bangladesh since 2004. We Deliver.',
        'url' => route('home'),
    ])
@endpush

@section('content')
@php
    $pin = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>';
    $homeProjects = collect();
    foreach (($phaseBaseProject ?? []) as $group) {
        foreach ($group as $proj) { if (!$homeProjects->contains('id', $proj->id)) $homeProjects->push($proj); }
    }
    $homeProjects = $homeProjects->take(8);
    $badgeClass = function ($phaseName) {
        $n = strtolower((string) $phaseName);
        return str_contains($n, 'complete') ? 'b-completed' : (str_contains($n, 'upcoming') ? 'b-upcoming' : 'b-ongoing');
    };
@endphp

@php $slideTotal = count($sliders ?? []) ? count($sliders) + 1 : 2; @endphp

{{-- HERO --}}
<section class="hero" id="top" aria-label="Featured">
    <div class="hero-track" id="heroTrack">
        <div class="slide" role="group" aria-roledescription="slide" aria-label="Featured video">
            <div class="slide-bg slide-bg-video">
                <img class="bg-poster" src="{{ asset('uploads/slider/slider-1.jpg') }}" alt="" aria-hidden="true">
                <iframe class="bg-video-frame" title="EPEC company video" data-vsrc="https://www.youtube-nocookie.com/embed/DGSd37-FK5E?autoplay=1&mute=1&loop=1&playlist=DGSd37-FK5E&controls=0&showinfo=0&rel=0&playsinline=1" src="" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="wrap"><div class="slide-in">
                <span class="eyebrow">Welcome to EPEC</span>
                <h1>Building excellence,<br><span class="hl">every day.</span></h1>
                <p>Delivering safe, innovative, and reliable steel building solutions anytime, anywhere.</p>
                <div class="hero-ctas">
                    <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation &#8594;</a>
                    <a class="btn btn-ghostlight" href="{{ route('frontend.projects') }}">View Projects</a>
                </div>
            </div></div>
        </div>
        @forelse($sliders ?? [] as $slider)
            <div class="slide" role="group" aria-roledescription="slide">
                <div class="slide-bg"><img src="{{ asset(optional($slider->image)->url) }}" alt="{{ $slider->title }}"></div>
                <div class="wrap"><div class="slide-in">
                    @if($slider->sub_title)<span class="eyebrow">{{ $slider->sub_title }}</span>@endif
                    <h1>{!! $slider->title !!}</h1>
                    @if($slider->description)<p>{{ strip_tags($slider->description) }}</p>@endif
                    <div class="hero-ctas">
                        <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
                        @if($slider->btn_link)
                            <a class="btn btn-ghostlight" href="{{ $slider->btn_link }}">{{ $slider->btn_text ?: 'Learn More' }}</a>
                        @else
                            <a class="btn btn-ghostlight" href="{{ route('frontend.projects') }}">View Projects</a>
                        @endif
                    </div>
                    <div class="trust-chips">
                        <span class="chip">Since 2004</span>
                        <span class="chip">PEB · Fabrication · Erection</span>
                        <span class="chip">Head office — Uttara, Dhaka</span>
                    </div>
                </div></div>
            </div>
        @empty
            <div class="slide" role="group" aria-roledescription="slide">
                <div class="slide-bg"><picture><source srcset="{{ asset('uploads/slider/slider-1.webp') }}" type="image/webp"><img src="{{ asset('uploads/slider/slider-1.jpg') }}" alt="EPEC steel building" width="1920" height="1080" fetchpriority="high"></picture></div>
                <div class="wrap"><div class="slide-in">
                    <span class="eyebrow">Since 2004 · Steel Building &amp; Construction</span>
                    <h1>Steel buildings.<br><span class="hl">Delivered</span> as promised.</h1>
                    <p>Planning, fabrication, transportation and erection of pre-engineered steel buildings — executed in-house, on time, without compromising quality.</p>
                    <div class="hero-ctas">
                        <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
                        <a class="btn btn-ghostlight" href="{{ route('frontend.projects') }}">View Projects</a>
                    </div>
                </div></div>
            </div>
        @endforelse
    </div>
    @if($slideTotal > 1)
        <div class="hero-controls">
            <div class="wrap">
                <button class="h-arrow" id="heroPrev" aria-label="Previous slide"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button class="h-arrow" id="heroNext" aria-label="Next slide"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M9 5l7 7-7 7"/></svg></button>
                <div class="h-dots" id="heroDots" role="tablist" aria-label="Slides"></div>
                <div class="h-count"><b id="hCur">01</b> / {{ str_pad($slideTotal, 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
    @endif
</section>

{{-- STATS --}}
<section class="stats" aria-label="EPEC at a glance">
    <div class="wrap">
        <div class="stat"><div class="stat-num">2004</div><div class="stat-lbl">Established</div></div>
        <div class="stat"><div class="stat-num"><span data-count="22">0</span><span class="suffix">+</span></div><div class="stat-lbl">Years of Experience</div></div>
        <div class="stat"><div class="stat-num"><span data-count="90">0</span><span class="suffix">%</span></div><div class="stat-lbl">Repeat Clients</div></div>
        <div class="stat"><div class="stat-num"><span data-count="3">0</span></div><div class="stat-lbl">Offices &amp; Factories</div></div>
    </div>
</section>

{{-- ABOUT --}}
<section class="section" id="about">
    <div class="wrap about-grid">
        <div class="about-media reveal">
            <img class="main" src="{{ asset(optional($aboutSection)->image ?? 'uploads/section/about-epec.jpg') }}" alt="EPEC engineers reviewing fabrication drawings at a steel building erection site" loading="lazy">
            <div class="exp-badge"><b>20+</b><span>Years of<br>Experience</span></div>
        </div>
        <div class="reveal d1">
            <span class="eyebrow dark">About EPEC</span>
            <h2 class="title">{{ optional($aboutSection)->title ?? 'About EPEC' }}</h2>
            <div class="tabs" role="tablist" aria-label="About EPEC">
                <button class="tab-btn" role="tab" aria-selected="true" data-tab="about">About</button>
                <button class="tab-btn" role="tab" aria-selected="false" data-tab="mission">Mission</button>
                <button class="tab-btn" role="tab" aria-selected="false" data-tab="vision">Vision</button>
                <button class="tab-btn" role="tab" aria-selected="false" data-tab="values">Values</button>
            </div>
            <div class="tab-pane active" data-pane="about">{!! optional($aboutSection)->about !!}</div>
            <div class="tab-pane" data-pane="mission">{!! optional($aboutSection)->mission !!}</div>
            <div class="tab-pane" data-pane="vision">{!! optional($aboutSection)->vission !!}</div>
            <div class="tab-pane" data-pane="values">{!! optional($aboutSection)->value !!}</div>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section class="section services" id="services">
    <div class="wrap">
        <div class="section-head center reveal">
            <span class="eyebrow dark">What We Do</span>
            <h2 class="title">{{ optional($serviceSection)->title ?? 'Services & Solutions' }}</h2>
            @if(optional($serviceSection)->description)<p class="lead">{!! strip_tags($serviceSection->description) !!}</p>@endif
        </div>
        <div class="service-grid">
            @forelse($services ?? [] as $service)
                <article class="svc-card reveal">
                    <div class="svc-top">
                        @if($service->icon)<span class="svc-icon"><img src="{{ asset($service->icon) }}" alt="" style="width:29px;height:29px;object-fit:contain"></span>@endif
                        <span class="svc-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3>{{ $service->name }}</h3>
                    {!! $service->detail !!}
                    <a class="svc-link" href="{{ route('quotation.index', ['service' => $service->name]) }}">Request this Service →</a>
                </article>
            @empty
                <p>No services available yet.</p>
            @endforelse
            <article class="svc-card svc-cta reveal">
                <h3>Not sure what you need?</h3>
                <p>Tell us about your project — our engineers respond with a quotation and honest advice. No obligation.</p>
                <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
            </article>
        </div>
    </div>
</section>

@include('frontend.partials.awards')

{{-- WHY EPEC --}}
<section class="section why" id="why">
    <div class="wrap why-grid">
        <div class="reveal">
            <span class="eyebrow">Why EPEC</span>
            <h2 class="title">{!! optional($strengthSection)->title ?? 'Why EPEC' !!}</h2>
            @if(optional($strengthSection)->description)<div class="lead">{!! strip_tags($strengthSection->description) !!}</div>@endif
            <div class="why-img"><img src="{{ asset(optional($strengthSection)->image ?? 'uploads/section/why-epec.jpg') }}" alt="Completed EPEC steel building with engineers in front" loading="lazy"></div>
        </div>
        <div class="why-cards">
            @forelse($whyEpecs ?? [] as $why)
                <article class="why-card reveal">
                    @if($why->icon)<span class="why-icon"><img src="{{ asset($why->icon) }}" alt="" style="width:26px;height:26px;object-fit:contain"></span>@endif
                    <h3>{{ $why->title }}</h3>
                </article>
            @empty
                <article class="why-card reveal"><h3>Superior Architecture</h3><p>Designs engineered for performance and presence.</p></article>
                <article class="why-card reveal"><h3>Uncompromised Quality</h3><p>Quality, health, safety and environment — without exception.</p></article>
                <article class="why-card reveal"><h3>Best Materials</h3><p>Specified, tested steel from trusted partners.</p></article>
                <article class="why-card reveal"><h3>On-Time Delivery</h3><p>Handover dates are kept — clients return.</p></article>
            @endforelse
        </div>
    </div>
</section>

{{-- PROJECTS --}}
<section class="section" id="projects">
    <div class="wrap">
        <div class="proj-head reveal">
            <div>
                <span class="eyebrow dark">Portfolio</span>
                <h2 class="title">Our <span class="hl">Projects</span></h2>
                <p class="lead" style="max-width:520px">Filter by phase — every card links to a full project page with specifications, gallery and videos.</p>
            </div>
            <div class="phase-tabs" role="tablist" aria-label="Filter projects by phase">
                <button class="phase-tab" role="tab" aria-selected="true" data-filter="all">All</button>
                @foreach($phases ?? [] as $phase)
                    <button class="phase-tab" role="tab" aria-selected="false" data-filter="{{ \Illuminate\Support\Str::slug($phase->name) }}">{{ $phase->name }}</button>
                @endforeach
            </div>
        </div>
        @php
            $spotProject = null;
            foreach (($phaseBaseProject ?? []) as $group) {
                foreach ($group as $proj) {
                    if (str_contains(strtolower(optional($proj->phase)->name ?? ''), 'ongoing')) { $spotProject = $proj; break 2; }
                }
            }
            if (!$spotProject) {
                foreach (($phaseBaseProject ?? []) as $group) {
                    foreach ($group as $proj) {
                        if (str_contains(strtolower(optional($proj->phase)->name ?? ''), 'complete')) { $spotProject = $proj; break 2; }
                    }
                }
            }
            $spotOngoing = $spotProject && str_contains(strtolower(optional($spotProject->phase)->name ?? ''), 'ongoing');
        @endphp
        @if($spotProject)
            <div class="spotlight reveal">
                <div class="spot-media"><img src="{{ asset($spotProject->banner) }}" alt="{{ $spotProject->title }}" loading="lazy"></div>
                <div>
                    <span class="eyebrow dark">Featured Project · {{ optional($spotProject->phase)->name }}</span>
                    <h3>{{ $spotProject->title }}</h3>
                    <p class="proj-loc"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ optional($spotProject->location)->name }}</p>
                    <div class="proj-meta">
                        @if(optional($spotProject->type)->name)<span class="pchip">{{ $spotProject->type->name }}</span>@endif
                        @if($spotProject->building_size)<span class="pchip"><b>{{ $spotProject->building_size }}</b> sqft</span>@endif
                    </div>
                    @if($spotOngoing)
                        <div class="progress-row"><span>Steel erection progress</span><span>65%</span></div>
                        <div class="progress-track"><div class="progress-fill" style="width:65%"></div></div>
                        <p style="font-size:13.5px;margin-top:10px;color:var(--muted)">Expected handover as per agreement · progress illustrative — confirmed per project plan.</p>
                    @endif
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px">
                        <a class="btn btn-navy btn-sm" href="{{ route('frontend.project.showBySlug', $spotProject) }}">View Project →</a>
                        <a class="btn btn-cta btn-sm" href="{{ route('quotation.index', ['project' => $spotProject->slug]) }}">Get Quote for Similar Work</a>
                    </div>
                </div>
            </div>
            <div class="case-grid reveal d1">
                <article class="case-card"><h4>The Challenge</h4><p>A very large industrial building had to be designed, fabricated and erected to a fixed schedule — with no room for material or programme slippage.</p></article>
                <article class="case-card"><h4>Our Solution</h4><p>EPEC handled design, Tangail fabrication and on-site erection in-house, engineered around the client's equipment loads and future expansion.</p></article>
                <article class="case-card"><h4>The Result</h4><p>Steel erection progressing to programme — the same disciplined delivery behind our repeat-client record.</p></article>
            </div>
        @endif
        <div class="proj-grid" id="projGrid">
            @forelse($homeProjects as $project)
                <article class="proj-card reveal" data-phase="{{ \Illuminate\Support\Str::slug(optional($project->phase)->name) }}">
                    <div class="proj-media">
                        <span class="badge {{ $badgeClass(optional($project->phase)->name) }}">{{ optional($project->phase)->name }}</span>
                        <img src="{{ asset($project->banner) }}" alt="{{ $project->title }}" loading="lazy">
                    </div>
                    <div class="proj-body">
                        <h3><a href="{{ route('frontend.project.showBySlug', $project) }}">{{ $project->title }}</a></h3>
                        <p class="proj-loc">{!! $pin !!}{{ $project->address }}</p>
                        <div class="proj-meta">
                            @if(optional($project->category)->name)<span class="pchip">{{ $project->category->name }}</span>@endif
                            @if($project->building_size)<span class="pchip"><b>{{ $project->building_size }}</b> sqft</span>@endif
                        </div>
                        <div class="proj-foot">
                            <a class="proj-quote" href="{{ route('quotation.index', ['project' => $project->title]) }}">Get Quote for Similar Work</a>
                            <span class="proj-arrow"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </div>
                    </div>
                </article>
            @empty
                <p>No projects published yet.</p>
            @endforelse
        </div>
        <div class="proj-more proj-more-cta">
            <p>Browse the full portfolio — or tell us what you need and get a quotation.</p>
            <div class="inline-btns">
                <a class="btn btn-cta" href="{{ route('frontend.projects') }}">See All Projects →</a>
                <a class="btn btn-outline" href="{{ route('quotation.index') }}">Get a Quotation →</a>
            </div>
        </div>
    </div>
</section>

{{-- PROCESS --}}
<section class="section process" id="process">
    <div class="wrap">
        <div class="section-head center reveal">
            <span class="eyebrow dark">How We Work</span>
            <h2 class="title">From drawing <span class="hl">to delivery</span></h2>
        </div>
        <div class="steps">
            <div class="step reveal"><div class="step-num">01</div><h3>Planning &amp; Design</h3><p>Structural design, drawings and documentation tailored to your site and load.</p></div>
            <div class="step reveal d1"><div class="step-num">02</div><h3>Fabrication</h3><p>Precision steel fabrication at our Tangail factories under strict quality control.</p></div>
            <div class="step reveal d2"><div class="step-num">03</div><h3>Transport &amp; Erection</h3><p>Safe transportation and fast on-site erection by experienced EPEC crews.</p></div>
            <div class="step reveal d3"><div class="step-num">04</div><h3>Delivery &amp; Maintenance</h3><p>Documented handover, then ongoing support — the reason clients return.</p></div>
        </div>
    </div>
</section>

{{-- LEADERSHIP --}}
<section class="section" id="leadership">
    <div class="wrap">
        <div class="section-head reveal">
            <span class="eyebrow dark">Leadership</span>
            <h2 class="title">Team behind <span class="hl">the success</span></h2>
        </div>
        <div class="lead-grid">
            <div class="reveal">
                @if(optional($messageSection)->description)
                    <div class="md-quote">{!! $messageSection->description !!}</div>
                @else
                    <p class="md-quote"><span class="qm">“</span>Our commitment is executive involvement and genuine client satisfaction. When we promise a date, we build backwards from it — safely, transparently, and without compromise.<span>”</span></p>
                @endif
                @php $mdImg = optional($messageSection)->image ?: 'uploads/team/md-shahjaman.jpg'; $mdName = optional($messageSection)->title ?: 'Engr. S. M. Shahjaman Shameem'; @endphp
                <div class="md-feature">
                    <img src="{{ asset($mdImg) }}" alt="{{ $mdName }}, Managing Director" loading="lazy">
                    <div class="md-feature-info">
                        <span class="md-role">Managing Director</span>
                        <b>{{ $mdName }}</b>
                        <p>Executive involvement and genuine client satisfaction on every project.</p>
                        <div class="md-chips"><span class="md-chip">Head Office · Uttara, Dhaka</span><span class="md-chip">Est. 2004</span></div>
                        <a class="md-link" href="{{ route('about.md') }}">Read the MD's message →</a>
                    </div>
                </div>
            </div>
            <div class="team-grid">
                @forelse(collect($teams ?? [])->take(4) as $member)
                    <article class="person reveal">
                        <img src="{{ asset(optional($member->image)->url) }}" alt="{{ $member->name }}" loading="lazy">
                        <div class="person-body"><b>{{ $member->name }}</b><span>{{ $member->designation }}</span></div>
                    </article>
                @empty
                    <p>Leadership profiles coming soon.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS + CLIENTS --}}
<section class="section voices" id="voices">
    <div class="wrap voices-grid">
        <div class="reveal">
            <span class="eyebrow dark">Testimonials</span>
            <h2 class="title" style="margin-bottom:28px">What our <span class="hl">clients say</span></h2>
            <div class="tst-stage" id="tstStage">
                @forelse($testimonials ?? [] as $testimonial)
                    <blockquote class="tst {{ $loop->first ? 'active' : '' }}">
                        <p>“{{ $testimonial->testimonial }}”</p>
                        <div class="tst-who">
                            @if(optional($testimonial->image)->url)
                                <img class="tst-ava" src="{{ asset($testimonial->image->url) }}" alt="{{ $testimonial->name }}" style="object-fit:cover">
                            @else
                                <span class="tst-ava">{{ strtoupper(substr($testimonial->name, 0, 1)) }}</span>
                            @endif
                            <div><b>{{ $testimonial->name }}</b><span>{{ $testimonial->profession }}</span></div>
                        </div>
                    </blockquote>
                @empty
                    <blockquote class="tst active"><p>Trusted by leading industrial groups across Bangladesh for steel buildings delivered on time.</p></blockquote>
                @endforelse
            </div>
            @if(count($testimonials ?? []) > 1)<div class="tst-dots" id="tstDots" aria-label="Testimonial selector"></div>@endif
        </div>
        <div class="reveal d1">
            <span class="eyebrow dark">Trusted By</span>
            <h2 class="title" style="margin-bottom:28px">Our valuable <span class="hl">clients</span></h2>
            <div class="client-grid">
                @forelse($clients ?? [] as $client)
                    <div class="client-tile"><img src="{{ asset($client->image) }}" alt="{{ $client->title }}" loading="lazy"></div>
                @empty
                    <p>Client logos coming soon.</p>
                @endforelse
            </div>
            <p style="margin-top:18px;font-size:14.5px">One thing we never compromise on: quality. That is why Bangladesh's leading industrial groups keep coming back.</p>
        </div>
    </div>
</section>

{{-- CTA --}}
<!-- FAQ -->
<section class="section" id="faq" style="padding-top:0">
    <div class="wrap">
        <div class="section-head center reveal">
            <span class="eyebrow dark">FAQ</span>
            <h2 class="title">Questions, <span class="hl">answered</span></h2>
            <p class="lead">Straight answers before you talk to our engineers.</p>
        </div>
        <div class="faq-list reveal d1">
            <details class="faq-item" open><summary>What does a pre-engineered steel building cost per sq ft?</summary><div class="faq-a"><p>There is no honest single rate — cost depends on span, height, cladding, crane loads, foundations and location. Send your drawing or BOQ through <a href="{{ route('quotation.index') }}">Get a Quotation</a> and our engineers will respond with itemised pricing within 1 working day.</p></div></details>
            <details class="faq-item"><summary>How long does fabrication and erection take?</summary><div class="faq-a"><p>Timelines depend on size, design complexity and site access. Because fabrication runs in parallel with civil works at our Tangail factories, overall programmes are typically much shorter than conventional construction — your agreed programme is fixed before fabrication begins.</p></div></details>
            <details class="faq-item"><summary>PEB steel vs conventional RCC — which is right for me?</summary><div class="faq-a"><p>Pre-engineered steel wins on speed, clear spans, future expansion and factory-controlled quality. Conventional construction can suit small or highly customised structures. We review both honestly during your consultation.</p></div></details>
            <details class="faq-item"><summary>What information do you need to give a quotation?</summary><div class="faq-a"><p>A plan or sketch with dimensions, the project location, intended use and your timeline is enough to start. Attach drawings or a BOQ on the quotation page — files are kept confidential.</p></div></details>
            <details class="faq-item"><summary>Which areas of Bangladesh do you serve?</summary><div class="faq-a"><p>Nationwide. Our head office is in Uttara, Dhaka, with two factories in Tangail handling fabrication and nationwide transportation and erection.</p></div></details>
            <details class="faq-item"><summary>Do you support the building after handover?</summary><div class="faq-a"><p>Yes. Every project closes with documented handover, and our maintenance support stays a phone call away — which is why most of our work comes from returning clients.</p></div></details>
        </div>
    </div>
</section>

<section class="cta-band" id="cta">
    <div class="wrap">
        <div class="reveal">
            <h2>Have a steel building<br><span class="hl">project in mind?</span></h2>
            <p>Tell us about your requirement — attach drawings or a BOQ and our engineering team will respond with pricing. Drawings kept confidential.</p>
        </div>
        <div class="cta-btns reveal d1">
            <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
            <a class="btn btn-ghostlight" href="{{ route('contact.index') }}">Contact Us</a>
        </div>
    </div>
</section>
@endsection

@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What does a pre-engineered steel building cost per sq ft?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "There is no honest single rate — cost depends on span, height, cladding, crane loads, foundations and location. Send your drawing or BOQ through Get a Quotation and our engineers will respond with itemised pricing within 1 working day."
      }
    },
    {
      "@type": "Question",
      "name": "How long does fabrication and erection take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Timelines depend on size, design complexity and site access. Because fabrication runs in parallel with civil works at our Tangail factories, overall programmes are typically much shorter than conventional construction — your agreed programme is fixed before fabrication begins."
      }
    },
    {
      "@type": "Question",
      "name": "PEB steel vs conventional RCC — which is right for me?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Pre-engineered steel wins on speed, clear spans, future expansion and factory-controlled quality. Conventional construction can suit small or highly customised structures. We review both honestly during your consultation and recommend what fits your project."
      }
    },
    {
      "@type": "Question",
      "name": "What information do you need to give a quotation?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A plan or sketch with dimensions, the project location, intended use and your timeline is enough to start. Attach drawings or a BOQ on the quotation page — files are kept confidential and used only to prepare your price."
      }
    },
    {
      "@type": "Question",
      "name": "Which areas of Bangladesh do you serve?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Nationwide. Our head office is in Uttara, Dhaka, with two factories in Tangail handling fabrication and nationwide transportation and erection."
      }
    },
    {
      "@type": "Question",
      "name": "Do you support the building after handover?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Every project closes with documented handover, and our maintenance support stays a phone call away — which is why most of our work comes from returning clients."
      }
    }
  ]
}
</script>
@endpush
