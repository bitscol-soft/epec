@extends('layouts.frontend')
@push('seo')
    @php
        $pageTitle=$page?->title ?? $title;
        $pageDescription=$page?->description ?? $description;
    @endphp
    
    @include('components.seo.seo',['title'=>$pageTitle,'description'=>$pageDescription,'url'=>route('page.show',$page?->slug)])
@endpush
@section('content')
    @if($page?->image?->url)
        <div class="container-fluid header bg-white page"
            style="background-image: url('{{ asset($page?->image?->url) }}'); padding: 450px 0 0 !important;">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-12 p-5 mt-lg-5 text-center">
                    <h1 class="animated fadeIn mb-4 text-shadow page-title">{{ $page?->title }}
                    </h1>
                    <h3 class="animated fadeIn mb-4 text-shadow page-sub-title">{{ $page?->sub_title }}</h3>
                </div>
            </div>
        </div>
    @endif
    <div class="container-xxl about-agro py-5">
        <div class="container">
            {!! $page?->description !!}
        </div>
    </div>
@endsection
