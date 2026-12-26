@extends('layouts.frontend')

@push('seo')
    @include('components.seo.seo', [
        'title' => 'Get a Quotation | EPEC Steel Building',
        'description' => 'Request a quotation for your steel building project — attach drawings or BOQ and our engineering team will respond with pricing.',
        'url' => route('quotation.index'),
    ])
@endpush

@section('content')
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span class="sep">›</span><span>Get a Quotation</span></nav>
        <h1>Get a <span class="hl">Quotation</span></h1>
        <p>Tell us about your requirement — attach drawings, BOQ or specs and our engineering team will respond with pricing.</p>
        <div class="badges">
            <span class="chip">⏱ Response within 1 working day</span>
            <span class="chip">🔒 Drawings kept confidential</span>
            <span class="chip">✍ NDA available for tenders</span>
        </div>
    </div>
</section>

<section class="section" style="padding-top:44px">
    <div class="wrap">
        <div class="form-layout">
            <div class="form-card">
                @if(session('quotation_ref'))
                    <div class="success-panel" style="display:block">
                        <span class="ok"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6"><path d="M4 12.5l5 5L20 6.5"/></svg></span>
                        <h3>Request received</h3>
                        <p>Thank you{{ session('quotation_name') ? ', ' . session('quotation_name') : '' }} — our engineering team will respond within 1 working day.<br>Your reference: <b style="color:var(--cta-dark)">{{ session('quotation_ref') }}</b></p>
                        <p style="margin-top:16px">
                            <a class="btn btn-navy btn-sm" href="{{ route('frontend.projects') }}">Browse Projects</a>
                            <a class="btn btn-outline btn-sm" href="{{ route('home') }}">Back Home</a>
                        </p>
                    </div>
                @else
                    <form id="rfqForm" method="POST" action="{{ route('quotation.store') }}" enctype="multipart/form-data">
                        <div class="rfq-progress" id="rfqProgress"><span class="on"></span><span></span><span></span></div>
                        <p class="rfq-step-label" id="rfqStepLabel">Step 1 of 3 — Your details</p>
                        @csrf
                        <div class="form-grid rfq-step" data-step="1">
                            <div class="field"><label for="rfqName">Full name <span class="req">*</span></label>
                                <input id="rfqName" name="name" required minlength="2" value="{{ old('name') }}" placeholder="Your full name">
                                @error('name')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                            <div class="field"><label for="rfqCompany">Company</label>
                                <input id="rfqCompany" name="company" value="{{ old('company') }}" placeholder="Company / organization"></div>
                            <div class="field"><label for="rfqEmail">Email <span class="req">*</span></label>
                                <input id="rfqEmail" name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com">
                                @error('email')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                            <div class="field"><label for="rfqPhone">Phone / WhatsApp <span class="req">*</span></label>
                                <input id="rfqPhone" name="phone" required value="{{ old('phone') }}" placeholder="+880 …">
                                @error('phone')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                            </div>
                        <div class="form-grid rfq-step" data-step="2" hidden>
                            <div class="field"><label for="rfqService">Service needed</label>
                                <select id="rfqService" name="service">
                                    <option value="">Select a service…</option>
                                    @foreach($services ?? [] as $svc)
                                        <option value="{{ $svc->name }}" {{ old('service', request('service')) === $svc->name ? 'selected' : '' }}>{{ $svc->name }}</option>
                                    @endforeach
                                    <option value="Other" {{ old('service', request('service')) === 'Other' ? 'selected' : '' }}>Other / Not sure</option>
                                </select></div>
                            <div class="field"><label for="rfqProject">Related project <span style="text-transform:none;letter-spacing:0">(optional)</span></label>
                                <input id="rfqProject" name="project" value="{{ old('project', request('project')) }}" placeholder="e.g. similar to AK Khan Power Plant"></div>
                            <div class="field"><label for="rfqLoc">Project location</label>
                                <input id="rfqLoc" name="location" value="{{ old('location') }}" placeholder="District / area"></div>
                            <div class="field"><label for="rfqSize">Approx. building size</label>
                                <select id="rfqSize" name="size">
                                    <option value="">Select range…</option>
                                    @foreach(['Under 10,000 sqft' => 's', '10,000 – 50,000 sqft' => 'm', '50,000 – 150,000 sqft' => 'l', '150,000 sqft +' => 'xl', 'Not sure yet' => 'unknown'] as $label => $val)
                                        <option value="{{ $label }}" {{ old('size') === $label ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select></div>
                            <div class="field full"><label for="rfqMsg">Requirement details <span class="req">*</span></label>
                                <textarea id="rfqMsg" name="message" rows="4" required minlength="10" placeholder="Building type, span, height, cladding, timeline — anything you know so far.">{{ old('message') }}</textarea>
                                @error('message')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror</div>
                            </div>
                        <div class="form-grid rfq-step" data-step="3" hidden>
                            <div class="field full"><label for="rfqFile">Attach drawings / BOQ / specs <span style="text-transform:none;letter-spacing:0">(PDF, JPG, DWG, ZIP — max 10 MB)</span></label>
                                <div class="dropzone" id="rfqDrop">Drag &amp; drop your drawings here — or click to browse
                                    <input id="rfqFile" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png,.dwg,.zip" style="display:block;margin:12px auto 0"></div>
                                <div id="rfqFileList"></div>
                                @error('attachment')<p class="form-note" style="color:#d33">{{ $message }}</p>@enderror
                                <p class="form-note">Files are kept confidential and used only to prepare your quotation.</p></div>
                            <div class="field full"><label class="consent"><input type="checkbox" required id="rfqConsent"><span>I agree to be contacted about this enquiry by phone, email or WhatsApp. <span class="req">*</span></span></label></div>
                        </div>
                        <div class="rfq-nav">
                            <button type="button" class="btn btn-outline" id="rfqBack" hidden>← Back</button>
                            <button type="button" class="btn btn-cta" id="rfqNext">Continue →</button>
                            <button class="btn btn-cta" type="submit" id="rfqSubmit" hidden>Request Quotation →</button>
                            <a class="btn btn-outline" id="rfqWhatsapp" href="https://wa.me/8801713009928" target="_blank" rel="noopener">Continue on WhatsApp</a>
                        </div>
                        <p class="form-note" id="draftNote" style="text-align:center;margin-top:12px">Your draft is saved automatically on this device.</p>
                    </form>
                @endif
            </div>

            <div>
                <div class="side-card">
                    <h3>What happens next</h3>
                    <div class="next-steps">
                        <div class="next-step"><span class="n">1</span><div><b>We review</b><p>Our engineers study your drawings and scope.</p></div></div>
                        <div class="next-step"><span class="n">2</span><div><b>We respond</b><p>Pricing and honest advice within 1 working day.</p></div></div>
                        <div class="next-step"><span class="n">3</span><div><b>We build</b><p>Design → fabrication → erection → handover.</p></div></div>
                    </div>
                </div>
                <div class="side-card">
                    <h3>Talk to us directly</h3>
                    <div class="side-actions">
                        <a class="btn btn-outline" href="{{ route('contact.index') }}">Office Contacts</a>
                        <a class="btn btn-outline" href="{{ route('home') }}#contact">Call / WhatsApp from footer</a>
                    </div>
                    <p class="form-note" style="margin-top:14px">Your enquiry is stored in our quotations inbox and emailed to the sales team — nothing is lost if email fails.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
