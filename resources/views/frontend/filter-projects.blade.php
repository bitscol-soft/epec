@extends('layouts.frontend')
@push('seo')
    @include('components.seo.seo',['title'=>$title,'description'=>$description,'url'=>request()->getHost()])
@endpush
@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-white p-0">
        <div class="container">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-12 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4 text-uppercase">{{ $meta->name }}</h1>
                    <nav aria-label="breadcrumb animated fadeIn">
                        <ol class="breadcrumb text-uppercase">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('frontend.projects') }}">Projects</a></li>
                            <li class="breadcrumb-item text-body active" aria-current="page">{{ $meta->name }}</li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>
    <!-- Header End -->
    <!-- Property List Start -->
    <div class="container-xxl py-5 products overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-md-9 mb-3">
                    <form action="{{ route('frontend.search') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" class="form-control" placeholder="Keyword....." name="keyword">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" placeholder="Location" name="location">
                            </div>
                            <div class="col-md-2">
                                <select name="category" id="category" class="form-control">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach

                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="phase" id="phase" class="form-control">
                                    @foreach ($phases as $phase)
                                        <option value="{{ $phase->id }}">{{ $phase->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-3" >
                    <div class="text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                    <ul class="nav nav-pills d-inline-flex mb-5" id="controls-1">
                        <li class="nav-item me-2">

                            <button type="button" class="btn btn-outline-primary active" data-filter="all" data-easyfilter="*">All</button>
                        </li>
                        @foreach ($categories as $category)
                            <li class="nav-item me-2">
                                <button type="button" class="btn btn-outline-primary"
                                    data-filter=".grid-{{ $category->name }}" data-easyfilter="{{$category->name}}">{{ $category->name }}</button>
                            </li>
                        @endforeach

                    </ul>
                </div>
                </div>
            </div>
            <div class="row g-4 grid-mixitup" id="grid-mixitup">
                @forelse ($projects as $project)
                    @include('components.project.project-grid', ['project' => $project])
                @empty
                    <p>Project Not Found</p>
                @endforelse
                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center">
                        {{ $projects->links() }}
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- Property List End -->
@endsection
@push('js')
    <script src="{{ asset('assets/frontend/lib/mixitup/mixitup.min.js') }}"></script>
    <script>

        var mixer = mixitup('.grid-mixitup');
        var mixer2 = mixitup('.list-mixitup');
    </script>
@endpush
