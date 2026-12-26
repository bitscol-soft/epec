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
                                        <div class="rfq-mode" role="tablist" aria-label="Choose quotation form">
                        <button type="button" class="rfq-mode-btn on" id="modeQuick" role="tab" aria-selected="true">&#9889; Quick Request<span>3 short steps — best with drawings ready</span></button>
                        <button type="button" class="rfq-mode-btn" id="modeAdv" role="tab" aria-selected="false">&#129517; Guided Requirements<span>Advanced — guided questions compile your brief</span></button>
                    </div>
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
    <form id="rfqAdvForm" method="POST" action="{{ route('quotation.store') }}" enctype="multipart/form-data" hidden>
      @csrf
      <div class="rfq-progress" id="advProgress"><span class="on"></span><span></span><span></span><span></span></div>
      <p class="rfq-step-label" id="advStepLabel">Step 1 of 4 — Your details</p>
      <div class="form-grid adv-step" data-astep="1">
        <div class="field"><label for="advName">Full name <span class="req">*</span></label><input id="advName" name="name" value="{{ old('name') }}" required minlength="2" placeholder="Your full name"></div>
        <div class="field"><label for="advCompany">Company</label><input id="advCompany" name="company" value="{{ old('company') }}" placeholder="Company / organization"></div>
        <div class="field"><label for="advEmail">Email <span class="req">*</span></label><input id="advEmail" name="email" value="{{ old('email') }}" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label for="advPhone">Phone / WhatsApp <span class="req">*</span></label><input id="advPhone" name="phone" value="{{ old('phone') }}" required placeholder="+880 …"></div>
      </div>
      <div class="form-grid adv-step" data-astep="2" hidden>
        <div class="field"><label for="advService">Service needed <span class="req">*</span></label>
          <select id="advService" name="service" required><option value="">Select a service…</option>
            @foreach($services ?? [] as $svc)
              <option value="{{ $svc->name }}" {{ old('service', request('service')) === $svc->name ? 'selected' : '' }}>{{ $svc->name }}</option>
            @endforeach
            <option value="Other" {{ old('service', request('service')) === 'Other' ? 'selected' : '' }}>Other / Not sure</option>
          </select></div>
        <div class="field"><label for="advProject">Project / company name</label><input id="advProject" name="project" value="{{ old('project') }}" placeholder="e.g. New garment factory, Gazipur"></div>
        <div class="field"><label for="advLoc">Project location</label><input id="advLoc" name="location" value="{{ old('location') }}" placeholder="District / area"></div>
        <div class="field"><label for="advTimeline">When do you need it?</label>
          <select id="advTimeline" name="adv_timeline"><option value="">Select…</option><option>As soon as possible</option><option>Within 1–3 months</option><option>In 3–6 months</option><option>Just exploring for now</option></select></div>
        <div class="field"><label for="advStage">Project stage</label>
          <select id="advStage" name="adv_stage"><option value="">Select…</option><option>Concept only — no drawings yet</option><option>Drawings ready</option><option>Tender / BOQ issued</option><option>Construction already started</option></select></div>
      </div>
      <div class="adv-step" data-astep="3" hidden>
        <div class="adv-panel" data-panel="steel-building">
          <p class="form-note" style="margin-bottom:14px">Building specs — answer what you know; “Not sure” is fine, our engineers will advise.</p>
          <div class="form-grid">
            <div class="field"><label for="advBType">Building type</label><select id="advBType" name="adv_btype"><option value="">Select…</option><option>PEB (pre-engineered)</option><option>Conventional steel</option><option>Hybrid (steel + RCC)</option><option>Not sure — advise me</option></select></div>
            <div class="field"><label for="advHeight">Eave height (metres)</label><input id="advHeight" name="adv_height" type="number" min="1" step="any" placeholder="e.g. 8"></div>
            <div class="field"><label for="advLen">Length (metres)</label><input id="advLen" name="adv_len" type="number" min="1" step="any" placeholder="e.g. 60"></div>
            <div class="field"><label for="advWid">Width / clear span (metres)</label><input id="advWid" name="adv_wid" type="number" min="1" step="any" placeholder="e.g. 30"></div>
            <div class="field full"><label>Approximate floor area</label><output id="advArea" class="adv-area">Enter length &amp; width to see the approximate floor area.</output><input type="hidden" name="size" id="advSize"></div>
            <div class="field"><label for="advCladding">Wall cladding</label><select id="advCladding" name="adv_cladding"><option value="">Select…</option><option>Metal sheet</option><option>Sandwich panel</option><option>RCC / brick wall</option><option>Not sure</option></select></div>
            <div class="field"><label for="advRoof">Roofing</label><select id="advRoof" name="adv_roof"><option value="">Select…</option><option>Standing seam metal</option><option>Corrugated sheet</option><option>With skylights / ventilation</option><option>Not sure</option></select></div>
            <div class="field"><label for="advInsulation">Insulation</label><select id="advInsulation" name="adv_insulation"><option value="">Select…</option><option>None needed</option><option>Insulation blanket</option><option>Sandwich panel roof/wall</option><option>Not sure</option></select></div>
            <div class="field"><label for="advMezz">Mezzanine / floors</label><select id="advMezz" name="adv_mezz"><option value="">Select…</option><option>No mezzanine</option><option>Office mezzanine</option><option>Storage mezzanine</option><option>Multi-storey</option></select></div>
            <div class="field"><label for="advCrane">Overhead crane</label><select id="advCrane" name="adv_crane"><option value="">Select…</option><option>None</option><option>1–5 ton</option><option>5–20 ton</option><option>Over 20 ton</option></select></div>
            <div class="field"><label for="advOpen">Openings (shutters / docks)</label><input id="advOpen" name="adv_open" placeholder="e.g. 4 roller shutters, 2 dock levelers"></div>
            <div class="field"><label for="advLoad">Floor loading / use</label><input id="advLoad" name="adv_load" placeholder="e.g. garment factory, 500 kg/m²"></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="construction-management" hidden>
          <p class="form-note" style="margin-bottom:14px">Construction scope — tick everything you want EPEC to handle.</p>
          <div class="form-grid">
            <div class="field full"><label class="consent"><input type="checkbox" name="adv_cm_scope" value="Civil & RCC works"><span>Civil &amp; RCC works</span></label>
              <label class="consent"><input type="checkbox" name="adv_cm_scope" value="Steel structure erection"><span>Steel structure erection</span></label>
              <label class="consent"><input type="checkbox" name="adv_cm_scope" value="Architectural & finishing"><span>Architectural &amp; finishing</span></label>
              <label class="consent"><input type="checkbox" name="adv_cm_scope" value="MEP coordination"><span>MEP coordination</span></label></div>
            <div class="field"><label for="advSite">Site condition</label><select id="advSite" name="adv_site"><option value="">Select…</option><option>New site (greenfield)</option><option>Existing building (brownfield / expansion)</option><option>Retrofit / repair</option></select></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="design-studio" hidden>
          <p class="form-note" style="margin-bottom:14px">Design deliverables — tick what you need.</p>
          <div class="form-grid">
            <div class="field full"><label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Architectural design"><span>Architectural design</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Structural design & calculations"><span>Structural design &amp; calculations</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Fabrication shop drawings"><span>Fabrication shop drawings</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="3D modelling / BIM"><span>3D modelling / BIM</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Approval support"><span>Approval / authority submission support</span></label></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="real-estate" hidden>
          <div class="form-grid">
            <div class="field"><label for="advPlot">Plot size</label><input id="advPlot" name="adv_plot" placeholder="e.g. 10 katha / 7,200 sqft"></div>
            <div class="field"><label for="advPurpose">Purpose</label><select id="advPurpose" name="adv_purpose"><option value="">Select…</option><option>Residential</option><option>Commercial</option><option>Industrial</option><option>Mixed use</option></select></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="trading" hidden>
          <div class="form-grid">
            <div class="field full"><label for="advProducts">Products needed</label><textarea id="advProducts" name="adv_products" rows="3" placeholder="e.g. roofing sheets, purlins, fasteners…"></textarea></div>
            <div class="field"><label for="advQty">Approx. quantity</label><input id="advQty" name="adv_qty" placeholder="e.g. 5,000 sqft of sheeting"></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="other" hidden>
          <div class="form-grid">
            <div class="field full"><label for="advGeneric">Tell us about your requirement</label><textarea id="advGeneric" name="adv_generic" rows="4" placeholder="Anything you know so far — size, location, timeline…"></textarea></div>
          </div>
        </div>
      </div>
      <div class="adv-step" data-astep="4" hidden>
        <p class="form-note" style="margin-bottom:12px">Please review your brief — this is exactly what our engineers will receive.</p>
        <div id="advSummary" class="adv-summary"></div>
        <div class="field full" style="margin-top:14px"><label for="advMsg">Compiled brief</label><textarea id="advMsg" name="message" rows="6" readonly></textarea></div>
        <div class="field full" style="margin-top:16px"><label>Drawings / documents <span style="text-transform:none;letter-spacing:0">(optional)</span></label>
          <div class="dropzone" id="advDrop">Drag &amp; drop files here — or click to browse
          <input id="advFile" name="attachment" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.dwg,.zip" style="display:block;margin:12px auto 0"></div>
          <div id="advFileList"></div></div>
        <div class="field full"><label class="consent"><input type="checkbox" required id="advConsent"><span>I agree to be contacted about this enquiry by phone, email or WhatsApp. <span class="req">*</span></span></label></div>
      </div>
      <div class="rfq-nav">
        <button type="button" class="btn btn-outline" id="advBack" hidden>← Back</button>
        <button type="button" class="btn btn-cta" id="advNext">Continue →</button>
        <button class="btn btn-cta" type="submit" id="advSubmit" hidden>Submit Guided Request →</button>
        <a class="btn btn-outline" id="advWhatsapp" href="https://wa.me/8801713009928" target="_blank" rel="noopener">Send via WhatsApp</a>
      </div>
      <p class="form-note" id="advDraftNote" style="text-align:center;margin-top:12px">Your draft is saved automatically on this device.</p>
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
