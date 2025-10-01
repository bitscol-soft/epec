<!-- Award Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h2 class="mb-3 heading-after">Awards That We Achieved</h2>

        </div>
        <div class="row wow fadeInUp" data-wow-delay="0.1s" style="width: 50%; margin:auto;">
            @forelse ($awards as $award)
                <div class="col-md-3 col-6 rounded p-1">
                    <div class="d-flex align-items-center justify-content-center p-2">
                        <img class="img-fluid flex-shrink-0 rounded" src="{{ asset($award?->image) }}">

                    </div>
                </div>
            @empty
                No Data Found
            @endforelse

        </div>
    </div>
</div>
<!-- Award End -->
