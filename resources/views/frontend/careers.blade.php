@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Careers | EPEC',
        'description' => 'Work with EPEC — current openings for engineers and fabrication specialists in Dhaka and Tangail.',
        'url' => route('careers.index'),
    ])
@endpush

@section('content')
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>';
    $openings = [
        ['Site Engineer', 'Mirsharai Economic Zone project site · Full-time'],
        ['Fabrication Supervisor', 'Factory 1 — Karatia, Tangail · Full-time'],
        ['Sales Engineer (Steel Buildings)', 'Head Office — Uttara, Dhaka · Full-time'],
    ];
@endphp
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Careers</span></nav>
        <h1>Work with <span class="hl">EPEC</span></h1>
        <p>Engineers, fabrication specialists and site teams — build what is next with us.</p>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="doc-layout">
            <div class="doc-body">
                <h2 style="margin-top:0">Open positions</h2>
                <table class="spec-table">
                    @foreach($openings as [$role, $meta])
                        <tr><th>{{ $role }}</th><td>{{ $meta }} · <a href="mailto:info@epec.com.bd?subject=Application%20-%20{{ urlencode($role) }}" style="color:var(--steel);font-weight:700">Apply by email</a></td></tr>
                    @endforeach
                </table>
                <h2>How to apply</h2>
                <p>Email your CV with the position title in the subject line to <a href="mailto:info@epec.com.bd" style="color:var(--steel);font-weight:700">info@epec.com.bd</a>. We review every application and contact shortlisted candidates.</p>
                                <h2>Apply Online</h2>
                @if(session('success'))<p style="font-weight:700;color:var(--good);margin-bottom:14px">✓ {{ session('success') }}</p>@endif
                <form method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data" style="margin-bottom:28px">
                    @csrf
                    <div class="form-grid">
                        <div class="field"><label>Full name <span class="req">*</span></label><input name="name" required minlength="2" value="{{ old('name') }}" placeholder="Your full name">@error('name')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field"><label>Phone / WhatsApp <span class="req">*</span></label><input name="phone" required value="{{ old('phone') }}" placeholder="+880 …">@error('phone')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field"><label>Email <span class="req">*</span></label><input name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com">@error('email')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field"><label>Position <span class="req">*</span></label>
                            <select name="position" required><option value="">Select a position…</option>@foreach(['Site Engineer', 'Fabrication Supervisor', 'Sales Engineer (Steel Buildings)', 'General Application'] as $pos)<option {{ old('position') === $pos ? 'selected' : '' }}>{{ $pos }}</option>@endforeach</select>@error('position')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                        <div class="field full"><label>Cover note <span style="text-transform:none;letter-spacing:0">(optional)</span></label><textarea name="message" rows="3" placeholder="Experience, qualifications…">{{ old('message') }}</textarea></div>
                        <div class="field full"><label>CV / résumé <span style="text-transform:none;letter-spacing:0">(PDF or DOC, max 5 MB)</span></label><input type="file" name="cv" accept=".pdf,.doc,.docx">@error('cv')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                    </div>
                    <button class="btn btn-navy" type="submit" style="margin-top:16px">Submit Application →</button>
                </form>

                <h2>Life at EPEC</h2>
                <ul>
                    <li>{!! $check !!}<span>Work on landmark industrial projects across Bangladesh</span></li>
                    <li>{!! $check !!}<span>In-house design, fabrication and erection — learn the full chain</span></li>
                    <li>{!! $check !!}<span>Safety-first sites with resident-engineer supervision</span></li>
                </ul>
            </div>
            <div>
                <div class="side-card">
                    <h3>Don't see your role?</h3>
                    <p style="font-size:14.5px">Send your CV anyway — we keep strong candidates in mind for upcoming projects.</p>
                    <div class="side-actions"><a class="btn btn-cta" href="mailto:info@epec.com.bd?subject=CV%20-%20EPEC%20Careers">Send CV →</a></div>
                </div>
                <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
                    <h3 style="color:#fff">Discuss your project</h3>
                    <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
                    <div class="side-actions"><a class="btn btn-cta" href="{{ route('quotation.index') }}">Get a Quotation →</a></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
