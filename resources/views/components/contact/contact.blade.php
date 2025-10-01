<div class="row justify-content-center align-items-center">
    @forelse ($contacts as $contact)
        <div class="col-12 wow mb-1 fadeInUp address-info mb-3" data-wow-delay="0.1s">
            <div class="phone-contact bg-white px-3 py-1">
                <div class="row justify-content-center align-items-center">
                    <div class="col-sm-3 col-12 text-center">
                        @if($loop->first)<img class="img-fluid" src="{{asset('assets/frontend/img/head-office.png')}}" />@else<img class="img-fluid" src="{{asset('assets/frontend/img/factory.png')}}" />@endif<h5>{{ $contact->contact_of }}</h5>
                    </div>
                    <div class="col-sm-7 col-12">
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
                    <div class="col-sm-2 col-6">
                        @if($contact->qr_code)<div style="padding: 10px; border: 1px solid #e2e2e2"><img class="img-fluid" src="{{asset($contact->qr_code)}}" alt="{{ $contact->address }}" /></div>@endif
                    </div>
                </div>
                
            </div>
        </div>
    @empty
        No Contact Number Available
    @endforelse

</div>
