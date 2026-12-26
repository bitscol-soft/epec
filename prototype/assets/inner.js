/* EPEC inner-template behaviours (prototype) — Phase 3 ports to Alpine/Blade */
(function () {
  "use strict";
  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- projects listing: live filter + list toggle + reset ---------- */
  var grid = document.getElementById("projGrid");
  if (grid) {
    var cards = Array.prototype.slice.call(grid.querySelectorAll(".proj-card[data-phase]"));
    var fKw = document.getElementById("fKeyword"), fPhase = document.getElementById("fPhase"),
        fCat = document.getElementById("fCategory"), fType = document.getElementById("fType"),
        fLoc = document.getElementById("fLocation"), fSort = document.getElementById("fSort");
    var countEl = document.getElementById("resCount"), emptyEl = document.getElementById("emptyState");
    var chipsEl = document.getElementById("activeChips");
    function apply() {
      var kw = (fKw.value || "").toLowerCase().trim();
      var vis = 0; var labels = [];
      if (fPhase.value) labels.push(["fPhase", fPhase.options[fPhase.selectedIndex].text]);
      if (fCat.value) labels.push(["fCategory", fCat.options[fCat.selectedIndex].text]);
      if (fType.value) labels.push(["fType", fType.options[fType.selectedIndex].text]);
      if (fLoc.value) labels.push(["fLocation", fLoc.options[fLoc.selectedIndex].text]);
      if (kw) labels.push(["fKeyword", "“" + kw + "”"]);
      cards.forEach(function (c) {
        var ok = (!fPhase.value || c.dataset.phase === fPhase.value) &&
                 (!fCat.value || c.dataset.category === fCat.value) &&
                 (!fType.value || c.dataset.type === fType.value) &&
                 (!fLoc.value || c.dataset.location === fLoc.value) &&
                 (!kw || c.dataset.search.indexOf(kw) > -1);
        c.classList.toggle("hidden", !ok);
        if (ok) vis++;
      });
      /* sort by size */
      if (fSort.value === "size-desc" || fSort.value === "size-asc") {
        var sorted = cards.slice().sort(function (a, b) {
          return fSort.value === "size-desc" ? b.dataset.size - a.dataset.size : a.dataset.size - b.dataset.size;
        });
        sorted.forEach(function (c) { grid.appendChild(c); });
      }
      countEl.textContent = vis + (vis === 1 ? " project" : " projects");
      emptyEl.style.display = vis ? "none" : "block";
      chipsEl.innerHTML = labels.map(function (l) {
        return '<button type="button" class="fchip" data-clear="' + l[0] + '">' + l[1] + ' ✕</button>';
      }).join("");
      chipsEl.querySelectorAll("[data-clear]").forEach(function (ch) {
        ch.addEventListener("click", function () {
          var el = document.getElementById(ch.dataset.clear);
          el.value = ""; apply();
        });
      });
    }
    [fKw, fPhase, fCat, fType, fLoc, fSort].forEach(function (el) {
      el.addEventListener("input", apply); el.addEventListener("change", apply);
    });
    var reset = document.getElementById("resetFilters");
    if (reset) reset.addEventListener("click", function () {
      [fKw, fPhase, fCat, fType, fLoc].forEach(function (el) { el.value = ""; }); apply();
    });
    var gBtn = document.getElementById("viewGrid"), lBtn = document.getElementById("viewList"), mBtn = document.getElementById("viewMap"), mapView = document.getElementById("mapView");
    function setView(mode) {
      if (lBtn) lBtn.classList.toggle("on", mode === "list");
      if (gBtn) gBtn.classList.toggle("on", mode === "grid");
      if (mBtn) mBtn.classList.toggle("on", mode === "map");
      if (mode === "list") grid.classList.add("list-view"); else grid.classList.remove("list-view");
      grid.style.display = mode === "map" ? "none" : "";
      if (mapView) mapView.style.display = mode === "map" ? "" : "none";
    }
    if (gBtn) gBtn.addEventListener("click", function () { setView("grid"); });
    if (lBtn) lBtn.addEventListener("click", function () { setView("list"); });
    if (mBtn) mBtn.addEventListener("click", function () { setView("map"); });
    apply();
  }

  /* ---------- project detail: thumb swap + tabs ---------- */
  var mainImg = document.getElementById("detailMainImg");
  if (mainImg) {
    var thumbs = document.querySelectorAll(".d-thumb");
    thumbs.forEach(function (t) {
      t.addEventListener("click", function () {
        thumbs.forEach(function (x) { x.classList.remove("on"); });
        t.classList.add("on");
        mainImg.src = t.dataset.full;
        mainImg.alt = t.alt;
      });
    });
  }
  document.querySelectorAll(".d-tab").forEach(function (btn) {
    btn.addEventListener("click", function () {
      document.querySelectorAll(".d-tab").forEach(function (b) { b.setAttribute("aria-selected", "false"); });
      btn.setAttribute("aria-selected", "true");
      document.querySelectorAll(".d-pane").forEach(function (p) {
        p.classList.toggle("active", p.dataset.pane === btn.dataset.tab);
      });
    });
  });

  /* ---------- gallery: tabs + project filter + lightbox ---------- */
  var gWrap = document.getElementById("galleryWrap");
  if (gWrap) {
    var photos = Array.prototype.slice.call(gWrap.querySelectorAll(".g-item"));
    document.querySelectorAll(".g-tab").forEach(function (btn) {
      btn.addEventListener("click", function () {
        document.querySelectorAll(".g-tab").forEach(function (b) { b.setAttribute("aria-selected", "false"); });
        btn.setAttribute("aria-selected", "true");
        var tab = btn.dataset.gtab;
        document.getElementById("gPhotos").style.display = tab === "photos" ? "" : "none";
        document.getElementById("gVideos").style.display = tab === "videos" ? "" : "none";
      });
    });
    document.querySelectorAll(".g-fchip").forEach(function (chip) {
      chip.addEventListener("click", function () {
        document.querySelectorAll(".g-fchip").forEach(function (c) { c.classList.remove("on"); });
        chip.classList.add("on");
        var f = chip.dataset.gfilter;
        photos.forEach(function (it) {
          it.style.display = (f === "all" || it.dataset.project === f) ? "" : "none";
        });
      });
    });
    /* lightbox */
    var lb = document.getElementById("lightbox"), lbImg = document.getElementById("lbImg"),
        lbCap = document.getElementById("lbCaption"), lbCount = document.getElementById("lbCount");
    var lbList = [], lbIdx = 0;
    function openLb(item) {
      lbList = photos.filter(function (p) { return p.style.display !== "none"; });
      lbIdx = Math.max(0, lbList.indexOf(item));
      renderLb();
      lb.classList.add("open"); document.body.style.overflow = "hidden";
      document.getElementById("lbClose").focus();
    }
    function renderLb() {
      var it = lbList[lbIdx]; if (!it) return;
      lbImg.src = it.dataset.full || it.querySelector("img").src;
      lbCap.textContent = it.dataset.caption || "";
      lbCount.textContent = (lbIdx + 1) + " / " + lbList.length;
    }
    function closeLb() { lb.classList.remove("open"); document.body.style.overflow = ""; }
    photos.forEach(function (it) { it.addEventListener("click", function () { openLb(it); }); });
    document.getElementById("lbClose").addEventListener("click", closeLb);
    document.getElementById("lbPrev").addEventListener("click", function () { lbIdx = (lbIdx - 1 + lbList.length) % lbList.length; renderLb(); });
    document.getElementById("lbNext").addEventListener("click", function () { lbIdx = (lbIdx + 1) % lbList.length; renderLb(); });
    lb.addEventListener("click", function (e) { if (e.target === lb) closeLb(); });
    document.addEventListener("keydown", function (e) {
      if (!lb.classList.contains("open")) return;
      if (e.key === "Escape") closeLb();
      if (e.key === "ArrowLeft") document.getElementById("lbPrev").click();
      if (e.key === "ArrowRight") document.getElementById("lbNext").click();
    });
    /* video cards reuse lightbox shell with caption note */
    document.querySelectorAll(".v-card").forEach(function (vc) {
      vc.addEventListener("click", function () {
        lbImg.src = vc.dataset.full || vc.querySelector("img").src;
        lbCap.textContent = (vc.dataset.caption || "") + " — video footage to be embedded from project media in build.";
        lbCount.textContent = "Video";
        lb.classList.add("open"); document.body.style.overflow = "hidden";
      });
    });
  }

  /* ---------- RFQ: prefill from URL + draft autosave + fake submit ---------- */
  var rfq = document.getElementById("rfqForm");
  if (rfq) {
    var q = new URLSearchParams(window.location.search);
    var svc = document.getElementById("rfqService"), proj = document.getElementById("rfqProject");
    if (q.get("service") && svc) svc.value = q.get("service");
    if (q.get("project") && proj) proj.value = q.get("project").replace(/-/g, " ");
    /* restore draft */
    var saved = null;
    try { saved = JSON.parse(localStorage.getItem("epec-rfq-draft") || "null"); } catch (e) {}
    if (saved) {
      rfq.querySelectorAll("[name]").forEach(function (el) {
        if (saved[el.name] !== undefined && el.type !== "checkbox") el.value = saved[el.name];
      });
      var note = document.getElementById("draftNote");
      if (note) note.textContent = "Draft restored from this device.";
    }
    rfq.addEventListener("input", function () {
      var data = {};
      rfq.querySelectorAll("[name]").forEach(function (el) { if (el.type !== "file") data[el.name] = el.value; });
      try { localStorage.setItem("epec-rfq-draft", JSON.stringify(data)); } catch (e) {}
      var note = document.getElementById("draftNote");
      if (note) note.textContent = "Draft saved on this device ✓";
    });
    var fileInput = document.getElementById("rfqFile"), fileList = document.getElementById("rfqFileList");
    if (fileInput) fileInput.addEventListener("change", function () {
      fileList.innerHTML = Array.prototype.map.call(fileInput.files, function (f) {
        return "<span class='ffile'>📎 " + f.name + " (" + Math.max(1, Math.round(f.size / 1024)) + " KB)</span>";
      }).join("");
    });
    rfq.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!rfq.checkValidity()) { rfq.reportValidity(); return; }
      var ref = "EPEC-RFQ-2026-" + String(Math.floor(1000 + Math.random() * 9000));
      document.getElementById("rfqRef").textContent = ref;
      document.getElementById("rfqSuccess").style.display = "block";
      rfq.style.display = "none";
      try { localStorage.removeItem("epec-rfq-draft"); } catch (err) {}
      window.scrollTo({ top: 0, behavior: reduced ? "auto" : "smooth" });
    });
  }

  /* ---------- contact form: fake submit with toast (prototype) ---------- */
  var cf = document.getElementById("contactForm");
  if (cf) cf.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!cf.checkValidity()) { cf.reportValidity(); return; }
    document.getElementById("contactSuccess").style.display = "block";
    cf.reset();
    setTimeout(function () { document.getElementById("contactSuccess").style.display = "none"; }, 6000);
  });
})();
/* ---------- RFQ multi-step wizard + drag & drop + WhatsApp continuation ---------- */
(function () {
  var form = document.getElementById("rfqForm");
  if (!form) return;
  var steps = form.querySelectorAll(".rfq-step"),
      bars = document.querySelectorAll("#rfqProgress span"),
      label = document.getElementById("rfqStepLabel"),
      back = document.getElementById("rfqBack"),
      next = document.getElementById("rfqNext"),
      submit = document.getElementById("rfqSubmit"),
      wa = document.getElementById("rfqWhatsapp");
  if (!steps.length) return;
  var labels = { 1: "Step 1 of 3 — Your details", 2: "Step 2 of 3 — Project details", 3: "Step 3 of 3 — Attachments & confirmation" };
  var cur = 1;
  function show(n) {
    cur = n;
    steps.forEach(function (s) { s.hidden = parseInt(s.getAttribute("data-step"), 10) !== n; });
    bars.forEach(function (b, i) { b.classList.toggle("on", i < n); });
    if (label) label.textContent = labels[n];
    if (back) back.hidden = n === 1;
    if (next) next.hidden = n === 3;
    if (submit) submit.hidden = n !== 3;
  }
  function validStep(n) {
    var fields = steps[n - 1].querySelectorAll("input,select,textarea");
    for (var i = 0; i < fields.length; i++) {
      if (!fields[i].checkValidity()) { fields[i].reportValidity(); fields[i].focus(); return false; }
    }
    return true;
  }
  if (next) next.addEventListener("click", function () { if (validStep(cur)) show(Math.min(3, cur + 1)); });
  if (back) back.addEventListener("click", function () { show(Math.max(1, cur - 1)); });
  if (wa) wa.addEventListener("click", function () {
    var g = function (id) { var e = document.getElementById(id); return e ? e.value : ""; };
    var txt = "Hello EPEC, I would like a quotation.\n" + (g("rfqName") ? "Name: " + g("rfqName") + "\n" : "") + (g("rfqService") ? "Service: " + g("rfqService") + "\n" : "") + (g("rfqLoc") ? "Location: " + g("rfqLoc") + "\n" : "") + (g("rfqMsg") ? "Requirement: " + g("rfqMsg") : "");
    wa.href = "https://wa.me/8801713009928?text=" + encodeURIComponent(txt);
  });
  var drop = document.getElementById("rfqDrop"), file = document.getElementById("rfqFile");
  if (drop && file) {
    drop.addEventListener("click", function (e) { if (e.target !== file) file.click(); });
    ["dragenter", "dragover"].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("drag"); }); });
    ["dragleave", "drop"].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("drag"); }); });
    drop.addEventListener("drop", function (e) { if (e.dataTransfer && e.dataTransfer.files) { file.files = e.dataTransfer.files; file.dispatchEvent(new Event("change", { bubbles: true })); } });
  }
  show(1);
})();

/* ---------- prototype: visit / callback / interest forms (demo success) ---------- */
document.querySelectorAll(".visit-form,.callback-form,.interest-form").forEach(function (f) {
  f.addEventListener("submit", function (e) {
    e.preventDefault();
    var s = f.parentElement.querySelector(".mini-success");
    f.hidden = true;
    if (s) s.hidden = false;
  });
});
