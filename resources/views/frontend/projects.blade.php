@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Our Projects | EPEC — Steel Building & Construction Bangladesh',
        'description' => 'Completed, ongoing and upcoming EPEC steel building projects across Bangladesh. Filter by phase, category, type and location.',
        'url' => route('frontend.projects'),
    ])
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Projects</span></nav>
        <h1>Our <span class="hl">Projects</span></h1>
        <p>Steel buildings and construction delivered across Bangladesh — filter by phase, category, type or location. Every project opens a full page with specifications, gallery and video.</p>
        <div class="badges"><span class="chip">Completed</span><span class="chip">On Going</span><span class="chip">Upcoming</span></div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="filter-bar"><div class="filter-card">
            <form class="filter-grid" method="GET" action="{{ route('frontend.projects') }}" role="search" aria-label="Filter projects">
                <div class="field"><label for="fKeyword">Keyword</label>
                    <input id="fKeyword" name="keyword" type="search" value="{{ request('keyword') }}" placeholder="Project name, location…"></div>
                <div class="field"><label for="fPhase">Phase</label>
                    <select id="fPhase" name="phase"><option value="">All phases</option>
                        @foreach($phases as $phase)<option value="{{ $phase->id }}" {{ (string) request('phase') === (string) $phase->id ? 'selected' : '' }}>{{ $phase->name }}</option>@endforeach
                    </select></div>
                <div class="field"><label for="fCategory">Category</label>
                    <select id="fCategory" name="category"><option value="">All categories</option>
                        @foreach($categories as $category)<option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>@endforeach
                    </select></div>
                <div class="field"><label for="fType">Type</label>
                    <select id="fType" name="type"><option value="">All types</option>
                        @foreach($types as $type)<option value="{{ $type->id }}" {{ (string) request('type') === (string) $type->id ? 'selected' : '' }}>{{ $type->name }}</option>@endforeach
                    </select></div>
                <div class="field"><label for="fLocation">Location</label>
                    <select id="fLocation" name="location"><option value="">All locations</option>
                        @foreach($locations as $location)<option value="{{ $location->id }}" {{ (string) request('location') === (string) $location->id ? 'selected' : '' }}>{{ $location->name }}</option>@endforeach
                    </select></div>
                <button class="btn btn-cta btn-sm" type="submit">Search Projects</button>
            </form>
            @if(request()->query())
                <div class="fchip-row">
                    @foreach(request()->query() as $key => $val)
                        @if($key !== 'sort')
                            <a class="fchip" href="{{ route('frontend.projects', array_diff_key(request()->query(), [$key => 1])) }}">{{ ucfirst($key) }}: {{ $val }} ✕</a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div></div>

        <div class="list-toolbar">
            <span class="res-count" id="resCount">{{ $projects->total() }} {{ $projects->total() === 1 ? 'project' : 'projects' }}</span>
            <div class="field" style="width:190px"><label for="fSort" style="margin-bottom:4px">Sort</label>
                <select id="fSort" name="sort" form="sortForm" onchange="document.getElementById('sortMirror').value=this.value;document.getElementById('sortForm').submit()" style="padding:9px 12px">
                    <option value="" {{ !request('sort') ? 'selected' : '' }}>Newest first</option>
                    <option value="size-desc" {{ request('sort') === 'size-desc' ? 'selected' : '' }}>Size: largest</option>
                    <option value="size-asc" {{ request('sort') === 'size-asc' ? 'selected' : '' }}>Size: smallest</option>
                </select>
            </div>
            <form id="sortForm" method="GET" action="{{ route('frontend.projects') }}" style="display:none">
                @foreach(request()->except('sort') as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                <input type="hidden" name="sort" id="sortMirror">
            </form>
            <div class="view-toggles" role="group" aria-label="View mode">
                <button type="button" id="viewGrid" class="on">▦ Grid</button><button type="button" id="viewList">☰ List</button><button type="button" id="viewMap">◎ Map</button>
            </div>
        </div>

        @php
            $pinCoords = [
                'mirsharai' => [290, 318],
                'chittagong' => [268, 372],
                'gazipur' => [188, 198],
                'narayanganj' => [210, 254],
                'dhaka' => [196, 232],
                'tangail' => [152, 178],
            ];
        @endphp
        <div class="map-wrap" id="mapView" style="display:none">
            <div>
                <svg class="bd-map" viewBox="0 0 400 520" role="img" aria-label="Map of EPEC project locations in Bangladesh">
                    <path class="bd-land" d="M150,42 L212,24 L252,46 L236,82 L272,98 L262,142 L288,178 L302,232 L332,282 L306,332 L322,382 L286,432 L250,472 L214,456 L204,420 L168,398 L150,350 L120,300 L104,240 L116,180 L96,130 L122,88 Z"/>
                    <text x="368" y="36" class="pin-lab">N ↑</text>
                    <circle cx="152" cy="178" r="4.5" fill="#8FA6C2"/><text x="142" y="174" text-anchor="end" class="pin-lab">Tangail factories</text>
                    <circle cx="196" cy="232" r="4.5" fill="#8FA6C2"/><text x="186" y="228" text-anchor="end" class="pin-lab">Dhaka</text>
                    @foreach($projects as $mProject)
                        @php
                            $locName = strtolower(optional($mProject->location)->name ?? '');
                            $coord = null;
                            foreach ($pinCoords as $key => $xy) { if (str_contains($locName, $key)) { $coord = $xy; break; } }
                            $phaseName = strtolower(optional($mProject->phase)->name ?? '');
                            $mFill = str_contains($phaseName, 'complete') ? '#1E9E6A' : (str_contains($phaseName, 'upcoming') ? '#1F94D2' : '#F15A25');
                            $anchorTxt = ($coord && $coord[0] > 240) ? 'end' : 'start';
                            $labX = $coord ? ($coord[0] > 240 ? $coord[0] - 12 : $coord[0] + 12) : 0;
                        @endphp
                        @if($coord)
                            <a href="{{ route('frontend.project.showBySlug', $mProject) }}"><circle class="pin" cx="{{ $coord[0] }}" cy="{{ $coord[1] }}" r="7" fill="{{ $mFill }}"/><text x="{{ $labX }}" y="{{ $coord[1] - 4 }}" text-anchor="{{ $anchorTxt }}" class="pin-lab">{{ \Illuminate\Support\Str::limit($mProject->title, 24) }}</text></a>
                        @endif
                    @endforeach
                </svg>
                <p style="font-size:12.5px;color:var(--muted);margin-top:10px">Schematic map — indicative project locations. Click a pin to open the project.</p>
            </div>
            <div class="map-list">
                <p style="font-weight:700;color:var(--navy);margin-bottom:4px">Projects by location</p>
                @forelse($projects as $mProject)
                    @php
                        $ph = strtolower(optional($mProject->phase)->name ?? '');
                        $mFill = str_contains($ph, 'complete') ? '#1E9E6A' : (str_contains($ph, 'upcoming') ? '#1F94D2' : '#F15A25');
                    @endphp
                    <a class="map-item" href="{{ route('frontend.project.showBySlug', $mProject) }}"><span class="map-dot" style="background:{{ $mFill }}"></span><span><b>{{ $mProject->title }}</b><span>{{ optional($mProject->location)->name }} · {{ optional($mProject->phase)->name }}</span></span></a>
                @empty
                    <p>No projects to show on the map yet.</p>
                @endforelse
            </div>
        </div>
                <form method="GET" action="{{ route('frontend.projects') }}" class="filter-bar" role="search" aria-label="Filter projects" style="margin-bottom:26px">
            <div class="filter-card">
                <div class="filter-grid">
                    <div class="field"><label for="pfKeyword">Keyword</label><input id="pfKeyword" name="keyword" type="search" value="{{ request('keyword') }}" placeholder="Project name, location…"></div>
                    <div class="field"><label for="pfPhase">Phase</label>
                        <select id="pfPhase" name="phase"><option value="">All phases</option>
                        @foreach($phases as $phase)<option value="{{ $phase->id }}" {{ (string) request('phase') === (string) $phase->id ? 'selected' : '' }}>{{ $phase->name }}</option>@endforeach</select></div>
                    <div class="field"><label for="pfCategory">Category</label>
                        <select id="pfCategory" name="category"><option value="">All categories</option>
                        @foreach($categories as $category)<option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>@endforeach</select></div>
                    <div class="field"><label for="pfType">Type</label>
                        <select id="pfType" name="type"><option value="">All types</option>
                        @foreach($types as $type)<option value="{{ $type->id }}" {{ (string) request('type') === (string) $type->id ? 'selected' : '' }}>{{ $type->name }}</option>@endforeach</select></div>
                    <div class="field"><label for="pfLocation">Location</label>
                        <select id="pfLocation" name="location"><option value="">All locations</option>
                        @foreach($locations as $location)<option value="{{ $location->id }}" {{ (string) request('location') === (string) $location->id ? 'selected' : '' }}>{{ $location->name }}</option>@endforeach</select></div>
                    <div class="field"><label for="pfSort">Sort</label>
                        <select id="pfSort" name="sort">
                            <option value="" {{ !request('sort') ? 'selected' : '' }}>Newest first</option>
                            <option value="size-desc" {{ request('sort') === 'size-desc' ? 'selected' : '' }}>Size: largest</option>
                            <option value="size-asc" {{ request('sort') === 'size-asc' ? 'selected' : '' }}>Size: smallest</option>
                        </select></div>
                    <button class="btn btn-cta btn-sm" type="submit">Search Projects</button>
                    <a class="btn btn-outline btn-sm" href="{{ route('frontend.projects') }}">Reset</a>
                </div>
                <p class="res-count" style="margin-top:12px">{{ $projects->total() }} project{{ $projects->total() === 1 ? '' : 's' }} found</p>
            </div>
        </form>

        <div class="proj-grid" id="projGrid">
            @forelse($projects as $project)
                <article class="proj-card" data-phase="{{ $project->phase_id }}" data-category="{{ $project->category_id }}" data-type="{{ $project->type_id }}" data-location="{{ $project->location_id }}" data-size="{{ preg_replace('/[^0-9]/', '', $project->building_size) }}" data-search="{{ strtolower($project->title . ' ' . $project->address) }}">
                    <div class="proj-media">
                        <span class="badge {{ str_contains(strtolower(optional($project->phase)->name ?? ''), 'complete') ? 'b-completed' : (str_contains(strtolower(optional($project->phase)->name ?? ''), 'upcoming') ? 'b-upcoming' : 'b-ongoing') }}">{{ optional($project->phase)->name }}</span>
                        <img src="{{ asset($project->banner) }}" alt="{{ $project->title }}" loading="lazy">
                    </div>
                    <div class="proj-body">
                        <h3><a href="{{ route('frontend.project.showBySlug', $project) }}">{{ $project->title }}</a></h3>
                        <p class="proj-loc"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $project->address }}</p>
                        <div class="proj-meta">
                            @if(optional($project->type)->name)<span class="pchip">{{ $project->type->name }}</span>@endif
                            @if(optional($project->category)->name)<span class="pchip">{{ $project->category->name }}</span>@endif
                            @if($project->building_size)<span class="pchip"><b>{{ $project->building_size }}</b> sqft</span>@endif
                        </div>
                        <div class="proj-foot">
                            <a class="proj-quote" href="{{ route('quotation.index', ['project' => $project->title]) }}">Get Quote for Similar Work</a>
                            <span class="proj-arrow"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column:1/-1" class="empty-state" id="emptyState" >
                    <h3>No projects match those filters</h3>
                    <p>Try removing a filter — or tell us what you are planning and we will quote it.</p>
                    <p style="margin-top:18px"><a class="btn btn-navy btn-sm" href="{{ route('frontend.projects') }}">Reset all filters</a>
                    <a class="btn btn-cta btn-sm" href="{{ route('quotation.index') }}">Get a Quotation</a></p>
                </div>
            @endforelse
        </div>
        <div class="empty-state" id="emptyStateJs" style="display:none">
            <h3>No projects match those filters</h3>
            <p>Try removing a filter — or tell us what you are planning and we will quote it.</p>
        </div>

        <div class="pagination" style="border:0;background:none">
            {{ $projects->links() }}
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="wrap">
        <div><h2>Have a steel building<br><span class="hl">project in mind?</span></h2>
        <p>Attach drawings or a BOQ and our engineering team will respond with pricing. Drawings kept confidential.</p></div>
        <div class="cta-btns">
            <a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a>
            <a class="btn btn-ghostlight" href="{{ route('contact.index') }}">Contact Us</a>
        </div>
    </div>
</section>
@endsection
