@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => ($sisterConcern->title ?? 'Sister Concern') . ' | EPEC',
        'description' => \Illuminate\Support\Str::limit(strip_tags($sisterConcern->description ?? ''), 155),
        'url' => request()->url(),
        'image' => $sisterConcern->banner ?? optional(optional($sisterConcern)->image)->url,
    ])
@endpush

@section('content')
@if($sisterConcern)
    <section class="page-hero">
        <div class="wrap">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span class="sep">›</span>
                <a href="{{ route('home') }}#units">Sister Concerns</a><span class="sep">›</span><span>{{ $sisterConcern->title }}</span>
            </nav>
            <h1>{{ $sisterConcern->title }}</h1>
            @if($sisterConcern->address)<p>{{ $sisterConcern->address }}</p>@endif
        </div>
    </section>

    <section class="section" style="padding-top:44px">
        <div class="wrap">
            <div class="doc-layout">
                <div class="doc-body">
                    @if(optional($sisterConcern->image)->url)
                        <div class="d-main-img" style="margin-bottom:28px"><img src="{{ asset($sisterConcern->image->url) }}" alt="{{ $sisterConcern->title }}"></div>
                    @elseif($sisterConcern->banner)
                        <div class="d-main-img" style="margin-bottom:28px"><img src="{{ asset($sisterConcern->banner) }}" alt="{{ $sisterConcern->title }}"></div>
                    @endif
                    {!! $sisterConcern->description !!}
                </div>
                <div>
                    <div class="side-card">
                        <h3>Contact</h3>
                        <table class="spec-table" style="border:0;box-shadow:none;background:none">
                            @if($sisterConcern->address)<tr><th>Address</th><td>{{ $sisterConcern->address }}</td></tr>@endif
                            @if($sisterConcern->phone)<tr><th>Phone</th><td>{{ $sisterConcern->phone }}</td></tr>@endif
                            @if($sisterConcern->email)<tr><th>Email</th><td>{{ $sisterConcern->email }}</td></tr>@endif
                        </table>
                        <div class="side-actions">
                            @if($sisterConcern->phone)<a class="btn btn-outline" href="tel:{{ preg_replace('/\s+/', '', $sisterConcern->phone) }}">☎ Call</a>@endif
                            <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
                        </div>
                        <div class="share-row">
                            @if($sisterConcern->facebook)<a href="{{ $sisterConcern->facebook }}" target="_blank" rel="noopener">Facebook</a>@endif
                            @if($sisterConcern->instagram)<a href="{{ $sisterConcern->instagram }}" target="_blank" rel="noopener">Instagram</a>@endif
                            @if($sisterConcern->twitter)<a href="{{ $sisterConcern->twitter }}" target="_blank" rel="noopener">Twitter</a>@endif
                            @if($sisterConcern->whatsapp)
                                <a href="{{ str_starts_with($sisterConcern->whatsapp, 'http') ? $sisterConcern->whatsapp : 'https://wa.me/' . preg_replace('/\D/', '', $sisterConcern->whatsapp) }}" target="_blank" rel="noopener">WhatsApp</a>
                            @endif
                        </div>
                    </div>
                    <div class="side-card">
                        <h3>More Sister Concerns</h3>
                        @foreach(\App\Models\SisterConcern::where('is_active', 1)->orderBy('title')->get() as $other)
                            <a class="doc-side-link {{ $other->slug === $sisterConcern->slug ? 'on' : '' }}" href="{{ route('concern.show', $other->slug) }}">{{ $other->title }} <span>→</span></a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="section"><div class="wrap">
        <div class="nf-card in">
            <div class="nf-code">404</div>
            <h2 class="title" style="font-size:26px">Concern not <span class="hl">found</span></h2>
            <p style="margin:14px auto 24px">This sister concern page is not available.</p>
            <a class="btn btn-cta" href="{{ route('home') }}">← Back Home</a>
        </div>
    </div></section>
@endif
@endsection
