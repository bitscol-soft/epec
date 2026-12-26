<div class="estimator" id="estimator">
    <h3>Steel Building Cost Estimator</h3>
    <p class="form-note" style="margin-bottom:16px">Instant indicative budget for a steel building in Bangladesh — adjust the inputs and we will price it exactly from your drawings.</p>
    <form id="estForm">
        <div class="form-grid">
            <div class="field"><label for="estArea">Building size (sqft)</label><input id="estArea" type="number" min="1000" step="1000" value="60000"></div>
            <div class="field"><label for="estType">Building use</label>
                <select id="estType">
                    <option value="warehouse">Warehouse (PEB)</option>
                    <option value="factory">Industrial factory</option>
                    <option value="commercial">Commercial complex</option>
                    <option value="cold">Cold storage</option>
                </select>
            </div>
            <div class="field"><label for="estHeight">Eave height</label>
                <select id="estHeight">
                    <option value="lt6">Up to 6 m</option>
                    <option value="6-9" selected>6–9 m</option>
                    <option value="9-12">9–12 m</option>
                    <option value="12+">Over 12 m</option>
                </select>
            </div>
            <div class="field"><label for="estCladding">Wall cladding</label>
                <select id="estCladding">
                    <option value="metal" selected>Metal sheet</option>
                    <option value="sandwich">Sandwich panel</option>
                    <option value="rcc">RCC / brick wall</option>
                </select>
            </div>
        </div>
    </form>
    <p style="margin-top:18px">Indicative range<br><span class="est-out" id="estOut">৳ –</span><br><span class="form-note" id="estOutSub">Enter your building size to see an indicative range.</span></p>
    <a class="btn btn-cta" id="estQuoteBtn" href="{{ route('quotation.index', ['service' => $serviceLabel ?? 'EPEC Steel Building']) }}" style="margin-top:16px">Get Exact Quotation →</a>
    <p class="est-note">Indicative only, for budgeting. Your final price depends on the structural design, steel tonnage, foundations, location and current steel rates — our engineers confirm it from your drawing or BOQ within 1 working day.</p>
</div>
