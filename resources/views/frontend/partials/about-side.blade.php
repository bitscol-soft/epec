@php
    $aboutLinks = [
        ['about.profile', 'Company Profile'],
        ['about.mission', 'Mission, Vision & Values'],
        ['about.md', 'Message from the MD'],
        ['about.leadership', 'Leadership & Team'],
        ['about.board', 'Board of Directors'],
        ['about.awards', 'Awards & Certifications'],
    ];
@endphp
<div class="side-card">
    <h3>About EPEC</h3>
    @foreach($aboutLinks as [$routeName, $label])
        <a class="doc-side-link {{ ($active ?? '') === $routeName ? 'on' : '' }}" href="{{ route($routeName) }}">{{ $label }} <span>→</span></a>
    @endforeach
</div>
<div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
    <h3 style="color:#fff">Discuss your project</h3>
    <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
    <div class="side-actions"><a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a></div>
</div>
