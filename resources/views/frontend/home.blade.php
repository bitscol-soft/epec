@extends('layouts.frontend')
@push('seo')
    @include('components.seo.seo',['title'=>$title,'description'=>$description,'url'=>request()->getHost()])
@endpush
@push('css')
    <link href="{{ asset('assets/frontend') }}/lib/lightbox/lightbox.min.css" rel="stylesheet">
    <link href="{{ asset('assets/frontend') }}/lib/slick/slick-theme.css" rel="stylesheet">
    <link href="{{ asset('assets/frontend') }}/lib/slick/slick.css" rel="stylesheet">
@endpush
@section('content')
    <!-- Slider Start -->
    <div class="container-fluid header bg-white p-0">
        <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
            <div class="col-md-12 animated fadeIn">
                <div class="owl-carousel header-carousel">
                    @forelse ($sliders as $slider)
                        <div class="owl-carousel-item py-5 text-center item-carousel"
                            style="background-image: url({{ asset($slider->image->url) }});">
                            <div class="carousel-content py-2 my-1">
                                <div class="p-1 mx-2 my-2">
                                    <h1 class="display-5 animated fadeIn mb-2 mt-5 text-theme-dark">{{ $slider->title }}</h1>
                                    <p class="animated fadeIn mb-2 pb-2" style="color: red; font-weight: bold; text-shadow: 2px 1px black;">{{ $slider->sub_title }}</p>
                                </div>
                                <a href="{{ $slider->btn_link }}"
                                    class="btn btn-dark py-1 px-3 me-3 animated fadeIn rounded-pill">{{ $slider->btn_text }}</a>
                            </div>
                        </div>
                    @empty
                        No Slider Item Found
                    @endforelse

                </div>
            </div>
        </div>

    </div>
    <!-- Slider End -->

    <!-- About Start -->
    <div class="container-xxl py-4 about-section bg-dark">
        <div class="container">
            <div class="row gx-4">
                
                <div class="col-md-6 wow fadeIn text-center" data-wow-delay="0.1s">
                    <img src="{{ asset($aboutSection?->image) }}" alt="" class="img-fluid">
                </div>
                <div class="col-md-6 wow fadeIn" data-wow-delay="0.1s">
                    <h2 class="mb-2"><span class="text-white">{{ $aboutSection?->title }}</span></h2>

                    <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                        <li class="nav-item rounded" role="presentation">
                            <button class="nav-link active" id="about-tab" data-bs-toggle="tab" data-bs-target="#about"
                                type="button" role="tab" aria-controls="about" aria-selected="true">About</button>
                        </li>
                        <li class="nav-item rounded" role="presentation">
                            <button class="nav-link" id="mission-tab" data-bs-toggle="tab" data-bs-target="#mission"
                                type="button" role="tab" aria-controls="mission" aria-selected="false">Mission</button>
                        </li>
                        <li class="nav-item  rounded" role="presentation">
                            <button class="nav-link" id="vission-tab" data-bs-toggle="tab" data-bs-target="#vission"
                                type="button" role="tab" aria-controls="vission" aria-selected="false">Vission</button>
                        </li>
                        <li class="nav-item rounded" role="presentation">
                            <button class="nav-link" id="value-tab" data-bs-toggle="tab" data-bs-target="#value"
                                type="button" role="tab" aria-controls="contact" aria-selected="false">Value</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active mt-3 px-2" id="about" role="tabpanel" aria-labelledby="about-tab">{!!$aboutSection?->about!!}
                        </div>
                        <div class="tab-pane fade mt-3 px-2" id="mission" role="tabpanel" aria-labelledby="mission-tab">
                            {!!$aboutSection?->mission!!}
                        </div>
                        <div class="tab-pane fade mt-3 px-2" id="vission" role="tabpanel" aria-labelledby="vission-tab">
                            {!!$aboutSection?->vission!!}
                        </div>
                        <div class="tab-pane fade mt-3 text-white px-2" id="value" role="tabpanel" aria-labelledby="value-tab">
                            {!!$aboutSection?->value!!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Service Start -->
    <div class="container-xxl py-5 services">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h2 class="mb-3 heading-after">{{ $serviceSection?->title }}</h2>
                <p class="mt-5">{!! $serviceSection?->description !!}</p>
            </div>
            <div class="service-grid">
                @forelse ($services as $service)
                    <div class="wow fadeInUp position-relative service-item" data-wow-delay="0.1s">
                        <a class="cat-item d-block bg-theme-light text-center rounded p-3" href="">
                            <div class="rounded p-3 single-item">
                                <div class="icon mb-3">
                                    <img class="img-fluid" src="{{ asset($service->icon) }}" alt="Icon">
                                </div>
                                <h6 class="text-capitalize">{{ $service->name }}</h6>
                            </div>
                        </a>
                        @if($service?->detail)
                            <div class="position-absolute service-detail rounded solution-dropdown-item">
                                {!!$service?->detail!!}
                            </div>
                        @endif
                    </div>
                @empty
                    No Service Available
                @endforelse

            </div>
        </div>
    </div>
    <!-- Service End -->
    
    <!-- Award Section Start-->
    @include('frontend.partials.awards')
    <!-- Award Section End -->
    
    <!-- Why Choose Us Start -->
    <div class="container-xxl why-epec">
        <div class="container">
            <div class="row align-items-center bg-dark why-epec-row py-5">
                <div class="col-lg-6 wow fadeIn px-0" data-wow-delay="0.1s">
                    <div class="about-img position-relative overflow-hidden p-5 pe-0">
                        <img class="img-fluid w-100 rounded" src="{{ asset($strengthSection?->image) }}">
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12 wow fadeIn text-white px-0" data-wow-delay="0.5s">
                    <div class="px-5">
                        <h2 class="mb-2 text-white">{{ $strengthSection?->title }}</h2>
                        <!--<p class="mb-2 fa-x">{{ $strengthSection?->sub_title }}</p>-->
                        <div class="row">
                            @forelse ($whyEpecs as $whyEpec)
                                <div class="col-md-6 col-sm-12 my-2">
                                    <a href="{{$whyEpec->url}}" class="wow fadeInUp service-item" data-wow-delay="0.1s">
                                        <div class="cat-item d-block bg-theme-light text-center rounded p-3">
                                            <div class="rounded p-3 single-item">
                                                <div class="icon mb-2">
                                                    <img class="img-fluid" src="{{ asset($whyEpec->icon) }}" alt="Icon">
                                                </div>
                                                <h6 class="text-capitalize">{{ $whyEpec->title }}</h6>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @empty
                                No Service Available
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us End -->


    <!-- Property List Start -->
    <div class="container-xxl py-5 products overflow-hidden">
        <div class="container">
            <div class="row g-0 gx-5 align-items-end">
                <div class="col-lg-6">
                    <div class="text-start mx-auto mb-5 wow slideInLeft" data-wow-delay="0.1s">
                        <h2 class="mb-3">Our Projects</h2>
                    </div>
                </div>
                
            </div>
            <div class="seach-box">
                <div class="row">
                    <div class="col-12">
                        <form action="{{route('frontend.search')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <input type="text" class="form-control" placeholder="Keyword....." name="keyword">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <input type="text" class="form-control" placeholder="Location" name="location">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <select name="category" id="category" class="form-control text-capitalize">
                                        @foreach ($categories as $category)
                                        <option value="{{$category->id}}" class="text-capitalize">{{$category->name}}</option>
                                        @endforeach
                                        
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <select name="phase" id="phase" class="form-control">
                                        @foreach ($phases as $phase)
                                        <option value="{{$phase->id}}">{{$phase->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <button type="submit" class="btn btn-primary w-100">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                </div>
            </div>
            <div class="tab-content">
                
                    @foreach($phaseBaseProject as $key=>$phaseProjects)
                        @php
                            $phases=explode('-',$key);
                        @endphp
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="my-4  wow slideInLeft" data-wow-delay="0.1s">{{$phases[0]}}</h3>
                            <a href="{{route('frontend.project.phase',$phases[1])}}" class="btn btn-outline-primary"><i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="row g-4 grid-mixitup text-center" id="grid-mixitup">
                            @forelse ($phaseProjects as $project)
                                @include('components.project.project-grid', ['project' => $project])
                            @empty
                                <p>Project Not Found</p>
                            @endforelse
    
                        </div>
                    @endforeach
                
                
                <a href="{{route('frontend.projects')}}" class="btn btn-success text-center mt-5">See All Projects</a>
            </div>
        </div>
    </div>
    <!-- Property List End -->

    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="mb-3 heading-after">Team Behind the Success</h1>

            </div>
            <div class="owl-carousel team-carousel">

                @forelse ($teams as $team)
                    <div class="wow fadeInUp" data-wow-delay="0.7s">
                        <div class="team-item rounded overflow-hidden position-relative">
                            <div class="">
                                <img src="{{ $team->image->url }}" alt="">
                                <div class="position-absolute start-50 translate-middle d-flex align-items-center team-member-social">
                                    <a class="btn btn-square mx-1" href="{{ $team->facebook_account }}"><i
                                            class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square mx-1" href="{{ $team->twitter_account }}"><i
                                            class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square mx-1" href="{{ $team->instagram_account }}"><i
                                            class="fab fa-instagram"></i></a>
                                </div>
                            </div>
                            <div class="text-center px-2 py-4 mt-3">
                                <h5 class="fw-bold mb-0">{{ $team->name }}</h5>
                                <small>{{ $team->designation }}</small>
                            </div>
                        </div>
                    </div>

                @empty
                    No Team Member Found
                @endforelse
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Would You Like Start -->
    <!--<div class="contact-section position-relative" style="margin-bottom: -20px;">-->
    <!--    <div class="google-map">-->
    <!--        <div style="width: 100%;height: 200px;"></div>-->
            <!--<iframe src="{{$locationMap->value}}" frameborder="0" style="width: 100%;height: 200px;"></iframe>-->
            <!-- You can even embed a Google Form here -->
    <!--    </div>-->
    <!--    <div class="get-in-touch-text position-absolute top-0 left-0 d-flex align-items-center justify-content-center" style="width: 100%;height: 200px; background:rgba(25, 102, 178, .4)">-->
    <!--        <h2 class="text-white"> Get in Touch</h2>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- Would You Like End  -->

    <!-- Would You Like Start -->
    <div class="container-xxl pb-3 pt-5 bg-dark">
        <div class="container overflow-hidden">
            <h2 class="text-white mb-4 text-center"> Get in Touch</h2>
            <div class="row justify-content-center align-items-center gx-5">
                <div class="col-md-8 col-12">
                    @includeIf('components.contact.contact')
                </div>
                <div class="col-md-4 col-12 home-contact" style="margin-top: -10px;">
                    <div class="wow fadeInUp" data-wow-delay="0.5s">
                        
                        <form action="{{ route('contact.store') }}" method="POST" class="mt-3">
                            @csrf
                            @method('POST')
                            <div class="row g-3">
                                <div class="col-md-12 mb-2 mt-0">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" placeholder="Your Name"
                                            name="name">
                                        <label for="name">Your Name</label>
                                    </div>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2 mt-0">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" placeholder="Your Email"
                                            name="email">
                                        <label for="email">Your Email</label>
                                    </div>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-2 mt-0">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="phone" placeholder="Your Phone"
                                            name="phone">
                                        <label for="phone">Your Phone Number</label>
                                    </div>
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="col-12 mb-2 mt-0">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Leave a message here" id="message" style="height: 120px" name="message"></textarea>
                                        <label for="message">Message</label>
                                    </div>
                                    @error('message')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-12 mb-2 mt-1">
                                    <button class="btn contact-btn w-100 py-3" type="submit">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Would You Like End  -->

    <!-- Testimonial Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-12">
                    <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                        <h1 class="mb-3">What Our Clients Say!</h1>
            
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                        <h1 class="mb-3">Our Valuable Clients!</h1>
            
                    </div>
                </div>
            </div>
            <div class="row align-items-center justify-content-center">
                <div class="col-md-6 col-12">
                    
                    <div class="testimonial-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
                        @forelse ($testimonials as $testimonial)
                            <div class="testimonial-item bg-light rounded p-3 mx-1">
                                <div class="bg-white border rounded p-4">
                                    <p>{{ $testimonial->testimonial }}</p>
                                    <div class="d-flex align-items-center">
                                        <img class="img-fluid flex-shrink-0 rounded"
                                            src="{{ asset($testimonial?->image?->url) }}" style="width: 45px; height: 45px;">
                                        <div class="ps-3">
                                            <h6 class="fw-bold mb-1">{{ $testimonial->name }}</h6>
                                            <small>{{ $testimonial->profession }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            No Data Found
                        @endforelse
        
                    </div>
                </div>
                <div class="col-md-6 col-12">
                    
                    <div class="slick">
                        @forelse ($clients as $client)
                        <div class="">
                            <div class="d-flex align-items-center justify-content-center">
                                <a href="{{ asset($client?->image) }}" data-lightbox="{{ $client->id }}"
                                    data-title="{{ $client?->title }}">
                                    <img class="client-logo flex-shrink-0 p-2" src="{{ asset($client?->image) }}">
                                </a>
                                
                            </div>
                            <h6 class="text-center">{{ $client?->title }}</h6>
                        </div>
                    @empty
                        No Data Found
                    @endforelse
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- Testimonial End -->
    
@endsection
@push('js')
    <script src="{{ asset('assets/frontend/lib/mixitup/mixitup.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/lib/lightbox/lightbox.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/lib/slick/slick.min.js') }}"></script>
    <!--<script src="{{ asset('assets/backend/plugins/masonry/masonry.pkgd.min.js') }}"></script>-->
    <script>
        $(document).ready(function(){
            
            $('.slick').slick({
                rows:2,
                infinite: true,
                slidesToShow: 4,
                slidesToScroll: 4,
                speed: 300,
                autoplay: true,
                responsive: {
                    576: {
                        items: 2,
                    },
                    992: {
                        items: 3,
                    },
                    1080: {
                        items: 4,
                    },
                },
            })
        });
        // $('.grid-mixitup').masonry();
        @if(session()->has('success'))
            alert("{{ session('success') }}")
        @endif 
        // var mixer = mixitup("#grid-mixitup");
        // var mixer = mixitup("#list-mixitup");
        
    </script>
@endpush
