@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Board of Directors | EPEC',
        'description' => 'The Board of Directors of EPEC — Chairman Mrs. Mahmuda Khatun Tamanna, Managing Director Engr. S. M. Shahjaman Shameem and the directors behind the company.',
        'url' => route('about.board'),
    ])
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>Board of Directors</span></nav>
        <h1>Board of <span class="hl">Directors</span></h1>
        <p>The governing body behind EPEC — oversight, strategy and accountability at the top of the company.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <div class="md-feature">
                    <img src="{{ asset('uploads/team/chairman-mahmuda.jpg') }}" alt="Mrs. Mahmuda Khatun Tamanna, Chairman" loading="lazy">
                    <div class="md-feature-info">
                        <span class="md-role">Chairman</span>
                        <h2>Mrs. Mahmuda Khatun Tamanna</h2>
                        <p>Chairman of the Board — strategic oversight and governance for EPEC's growth in Bangladesh and beyond.</p>
                        <div class="md-chips"><span class="md-chip">Board of Directors</span><span class="md-chip">Est. 2004</span></div>
                    </div>
                </div>

                @php $boardTeams = collect($teams ?? [])->reject(fn ($m) => str_contains($m->designation ?? '', 'Chairman')); @endphp
                <div class="team-grid">
                    @forelse($boardTeams as $member)
                        @php $isMd = str_contains($member->designation ?? '', 'Managing Director'); @endphp
                        <article class="person {{ $isMd ? 'featured' : '' }}">
                            @if(optional($member->image)->url)
                                <img src="{{ asset($member->image->url) }}" alt="{{ $member->name }}" loading="lazy">
                            @endif
                            <div class="person-body"><b>{{ $member->name }}</b><span>{{ $member->designation }}</span>@if($isMd)<p>Executive sponsor for every project — read his message to clients and partners.</p><a class="md-link" href="{{ route('about.md') }}">Message from the MD →</a>@endif</div>
                        </article>
                    @empty
                        <article class="person featured">
                            <img src="{{ asset('uploads/team/md-shahjaman.jpg') }}" alt="Engr. S. M. Shahjaman Shameem, Managing Director" loading="lazy">
                            <div class="person-body"><b>Engr. S. M. Shahjaman Shameem</b><span>Managing Director</span><p>Executive sponsor for every project — read his message to clients and partners.</p><a class="md-link" href="{{ route('about.md') }}">Message from the MD →</a></div>
                        </article>
                        <article class="person">
                            <img src="{{ asset('uploads/team/solaiman-akhter.jpg') }}" alt="Md Solaiman Akhter" loading="lazy">
                            <div class="person-body"><b>Md Solaiman Akhter</b><span>Director, Business Development &amp; Operations</span></div>
                        </article>
                        <article class="person">
                            <img src="{{ asset('uploads/team/65f524754ec57.jpg') }}" alt="Engr. Md. Mahmudul Alam" loading="lazy">
                            <div class="person-body"><b>Engr. Md. Mahmudul Alam</b><span>Director</span></div>
                        </article>
                        <article class="person">
                            <img src="{{ asset('uploads/team/663098bf96e85.png') }}" alt="Engr. Tahazzibul Munir" loading="lazy">
                            <div class="person-body"><b>Engr. Tahazzibul Munir</b><span>Director (Marketing)</span></div>
                        </article>
                        <article class="person">
                            <img src="{{ asset('uploads/team/atiqur-rahman.jpg') }}" alt="Engr. Atiqur Rahman" loading="lazy">
                            <div class="person-body"><b>Engr. Atiqur Rahman</b><span>Director</span></div>
                        </article>
                        <article class="person">
                            <img src="{{ asset('uploads/team/kamal-hossain.jpg') }}" alt="Engr. Kamal Hossain" loading="lazy">
                            <div class="person-body"><b>Engr. Kamal Hossain</b><span>Director</span></div>
                        </article>
                        <article class="person">
                            <img src="{{ asset('uploads/team/abdul-malek.jpg') }}" alt="Engr. Md. Abdul Malek" loading="lazy">
                            <div class="person-body"><b>Engr. Md. Abdul Malek</b><span>Advisor</span></div>
                        </article>
                    @endforelse
                </div>

                <p style="margin-top:22px">The Board sets EPEC's direction — quality, safety and compliance standards, financial discipline, and long-term value for clients, employees and shareholders. Day-to-day leadership is profiled on our <a href="{{ route('about.leadership') }}">Leadership &amp; Team</a> page.</p>
            </div>
            <div>
                @include('frontend.partials.about-side', ['active' => 'about.board'])
            </div>
        </div>
    </div>
</section>
@endsection
