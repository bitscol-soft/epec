@php
    /* Global branches — edit this list to add/update offices (pin position from lat/lon). */
    $gBranches = [
        ['country' => 'Bangladesh', 'city' => 'Dhaka', 'label' => 'Head Office — Uttara, Dhaka', 'url' => 'https://epec.com.bd', 'lat' => 23.81, 'lon' => 90.41, 'hq' => true],
        ['country' => 'Malaysia', 'city' => 'Kuala Lumpur', 'label' => 'Wangsa Maju, Kuala Lumpur', 'url' => 'https://epecinc.com/contact/', 'lat' => 3.15, 'lon' => 101.71],
        ['country' => 'United States', 'city' => 'New York', 'label' => 'EPEC Inc — New York, NY', 'url' => 'https://epecinc.com', 'lat' => 40.75, 'lon' => -74.0],
    ];
@endphp
<div class="gmodal-backdrop" id="gmodal" hidden>
    <div class="gmodal" role="dialog" aria-modal="true" aria-labelledby="gmodalTitle">
        <button class="gmodal-x" id="gmodalClose" type="button" aria-label="Close global offices"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        <p class="gmodal-kicker">Welcome to EPEC</p>
        <h2 class="gmodal-title" id="gmodalTitle">Our Global Presence</h2>
        <p class="gmodal-sub">From Bangladesh to the world — choose a location to visit that office's website.</p>
        <div class="gmap-wrap">
            <img class="gmap-img" src="{{ asset('images/world-dots.png') }}" alt="" aria-hidden="true">
            <div id="gmapPins">
                @foreach($gBranches as $b)
                    <a class="gpin" style="left:{{ round(($b['lon'] + 180) / 360 * 100, 2) }}%;top:{{ round((75 - $b['lat']) / 135 * 100, 2) }}%" href="{{ $b['url'] }}" target="_blank" rel="noopener" aria-label="Visit EPEC {{ $b['country'] }} website ({{ $b['city'] }})"><span class="gpin-dot"></span><span class="gpin-tip">{{ $b['city'] }}, {{ $b['country'] }}</span></a>
                @endforeach
            </div>
        </div>
        <div class="gbranch-list" id="gbranchList">
            @foreach($gBranches as $b)
                <a class="gbranch {{ !empty($b['hq']) ? 'hq' : '' }}" href="{{ $b['url'] }}" target="_blank" rel="noopener"><b>{{ $b['country'] }}</b><span>{{ $b['label'] }}</span></a>
            @endforeach
        </div>
        <div class="gmodal-foot">
            <button class="btn btn-navy" id="gmodalStay" type="button">Continue to Bangladesh Site</button>
            <span class="gmodal-note">Reopen anytime: Footer → Global Offices</span>
        </div>
    </div>
</div>
