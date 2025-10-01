@extends('layouts.frontend')
@push('seo')
    @include('components.seo.seo',['title'=>$title,'description'=>$description,'url'=>route('contact.index')])
@endpush
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/toastr/toastr.min.css') }}">
@endpush
@section('content')
    <!-- Header Start -->
    <div class="container-fluid bg-white p-0 page" style="background-image: url({{asset('assets/frontend/img/contact-bg.jpg')}}); background-size:cover; background-position: center;">
        <div class="row g-0 align-items-center justify-content-center" style="padding: 300px 0 0;">
            <div class="col-md-12 p-5 mt-lg-5 text-center">
                <h1 class="page-title animated fadeIn mb-4 text-shadow">Contact Us</h1>
                {{-- <nav aria-label="breadcrumb animated fadeIn">
                    <ol class="breadcrumb text-uppercase justify-content-center">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item text-body"><a href="{{ route('contact.index') }}">Contact</a></li>
                    </ol>
                </nav> --}}
            </div>
            <!--<div class="col-md-6 animated fadeIn mt-5">-->
            <!--    <img class="img-fluid" src="{{ asset('assets/frontend/img/copntact.jpg') }}" alt="">-->
            <!--</div>-->
        </div>
    </div>
    <!-- Header End -->
    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="mb-3 heading-after">Contact Us</h1>
                <p class="mt-5">
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                    @endif
                </p>
            </div>
            <div class="row g-4">
                @forelse ($contacts as $contact)
                    <div class="col-md-4 col-sm-12">
                        <div class="row justify-content-center align-items-center border border-info rounded mx-2 py-2 contact-item">
                            <div class="col-12 text-center">
                                @if($loop->first)<img class="img-fluid" src="{{asset('assets/frontend/img/head-office.png')}}" />@else<img class="img-fluid" src="{{asset('assets/frontend/img/factory.png')}}" />@endif<h5>{{ $contact->contact_of }}</h5>
                            </div>
                            <div class="col-12">
                                <p class="mb-2"><i class="fa fa-address-card address-icon"></i><span>:</span><span
                                class="text">{{ $contact->address }}</span>
                                </p>
                                <p class="mb-2"><a href="mailto::{{$contact->email}}"><i class="fa fa-envelope address-icon"></i><span>:</span><span
                                        class="text">{{ $contact->email }}</span></a>
                                </p>
                                <p class="mb-2"><a href="tel:{{$contact->phone_number}}"><i class="fa fa-phone address-icon"></i><span>:</span><span
                                        class="text">{{ $contact->phone_number }}</a></span>
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    No Contact Number Available
                @endforelse
                   
                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <iframe class="position-relative rounded w-100 h-100"
                        src="{{$locationMap->value}}"
                        frameborder="0" style="min-height: 400px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
                <div class="col-md-6">
                    <div class="wow fadeInUp" data-wow-delay="0.5s">

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            @method('POST')
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-info" id="name" placeholder="Your Name"
                                            name="name">
                                        <label for="name">Your Name</label>
                                    </div>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-info" id="email" placeholder="Your Email"
                                            name="email">
                                        <label for="email">Your Email</label>
                                    </div>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-info" id="phone" placeholder="Your Phone"
                                            name="phone">
                                        <label for="phone">Your Phone Number</label>
                                    </div>
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-info" placeholder="Leave a message here" id="message" style="height: 150px" name="message"></textarea>
                                        <label for="message">Message</label>
                                    </div>
                                    @error('message')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
     <!--<div class="row gy-4">-->
     <!--                   <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">-->
     <!--                       <div class="bg-light rounded p-3">-->
     <!--                           <div class="d-flex align-items-center bg-white rounded p-3"-->
     <!--                               style="border: 1px dashed rgba(0, 185, 142, .3)">-->
     <!--                               <div class="icon me-3" style="width: 45px; height: 45px;">-->
     <!--                                   <i class="fa fa-map-marker-alt text-primary"></i>-->
     <!--                               </div>-->
     <!--                               <span>{{ $address?->value }}</span>-->
     <!--                           </div>-->
     <!--                       </div>-->
     <!--                   </div>-->
     <!--                   <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.3s">-->
     <!--                       <div class="bg-light rounded p-3">-->
     <!--                           <div class="d-flex align-items-center bg-white rounded p-3"-->
     <!--                               style="border: 1px dashed rgba(0, 185, 142, .3)">-->
     <!--                               <div class="icon me-3" style="width: 45px; height: 45px;">-->
     <!--                                   <i class="fa fa-envelope-open text-primary"></i>-->
     <!--                               </div>-->
     <!--                               <span>{{ $email?->value }}</span>-->
     <!--                           </div>-->
     <!--                       </div>-->
     <!--                   </div>-->
     <!--                   <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.5s">-->
     <!--                       <div class="bg-light rounded p-3">-->
     <!--                           <div class="d-flex align-items-center bg-white rounded p-3"-->
     <!--                               style="border: 1px dashed rgba(0, 185, 142, .3)">-->
     <!--                               <div class="icon me-3" style="width: 45px; height: 45px;">-->
     <!--                                   <i class="fa fa-phone-alt text-primary"></i>-->
     <!--                               </div>-->
     <!--                               <span>{{ $phone1?->value }}</span>-->
     <!--                           </div>-->
     <!--                       </div>-->
     <!--                   </div>-->
     <!--               </div>-->
     <!--           </div>-->
@endsection
@push('js')
    <script src="{{ asset('assets/backend/plugins/toastr/toastr.min.js') }}"></script>
    <script>
        @if(session()->has('success'))
            alert("{{ session('success') }}")
        @endif 
    </script>
    @include('components.toast.success')
    @include('components.toast.error')
@endpush
