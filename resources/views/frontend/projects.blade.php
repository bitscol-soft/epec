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
                <button type="button" id="viewGrid" class="on">▦ Grid</button><button type="button" id="viewList">☰ List</button>
            </div>
        </div>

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
