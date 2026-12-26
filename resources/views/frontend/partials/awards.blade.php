@if(!empty($awards) && count($awards))
<section class="awards" aria-label="Awards and certifications">
    <div class="wrap">
        <p class="awards-lbl"><span>Credentials</span>Awards That We Achieved</p>
        <div class="award-logos">
            @foreach($awards as $award)
                <figure><img src="{{ asset($award->image) }}" alt="{{ $award->title }}" loading="lazy"></figure>
            @endforeach
        </div>
    </div>
</section>
@endif
